package objstore

import (
	"bytes"
	"context"
	"errors"
	"fmt"
	"io"
	"net/http"
	"os"
	"slices"
	"strings"

	"github.com/aws/aws-sdk-go-v2/aws"
	awsconfig "github.com/aws/aws-sdk-go-v2/config"
	"github.com/aws/aws-sdk-go-v2/service/s3"
	"github.com/aws/aws-sdk-go-v2/service/s3/types"
	"github.com/aws/smithy-go"
	smithyhttp "github.com/aws/smithy-go/transport/http"
)

type s3API interface {
	PutObject(ctx context.Context, in *s3.PutObjectInput, optFns ...func(*s3.Options)) (*s3.PutObjectOutput, error)
	GetObject(ctx context.Context, in *s3.GetObjectInput, optFns ...func(*s3.Options)) (*s3.GetObjectOutput, error)
	ListObjectsV2(ctx context.Context, in *s3.ListObjectsV2Input, optFns ...func(*s3.Options)) (*s3.ListObjectsV2Output, error)
	DeleteObject(ctx context.Context, in *s3.DeleteObjectInput, optFns ...func(*s3.Options)) (*s3.DeleteObjectOutput, error)
}

// S3Bucket implements Bucket over any S3-compatible object store (AWS S3
// Express One Zone, AWS S3 Standard, MinIO, Cloudflare R2, GCS S3-compat)
// using standard conditional writes (If-None-Match: * and If-Match: <etag>).
type S3Bucket struct {
	client s3API
	bucket string
	prefix string
}

// OpenS3Bucket constructs an S3Bucket from an "s3://bucket[/prefix]" URI using
// the default AWS SDK v2 credential and endpoint chain. When a custom endpoint
// URL (AWS_ENDPOINT_URL_S3 or AWS_ENDPOINT_URL) is configured for MinIO/R2,
// path-style addressing is enabled automatically unless disabled.
func OpenS3Bucket(ctx context.Context, uri string) (*S3Bucket, error) {
	bucket, prefix, err := ParseS3URI(uri)
	if err != nil {
		return nil, err
	}
	cfg, err := awsconfig.LoadDefaultConfig(ctx)
	if err != nil {
		return nil, fmt.Errorf("objstore: load AWS config: %w", err)
	}
	usePathStyle := strings.TrimSpace(os.Getenv("AWS_ENDPOINT_URL_S3")) != "" ||
		strings.TrimSpace(os.Getenv("AWS_ENDPOINT_URL")) != ""
	client := s3.NewFromConfig(cfg, func(o *s3.Options) {
		if usePathStyle {
			o.UsePathStyle = true
		}
	})
	return NewS3BucketWithClient(client, bucket, prefix), nil
}

// NewS3BucketWithClient wraps an explicit s3API client (used by tests).
func NewS3BucketWithClient(client s3API, bucket, prefix string) *S3Bucket {
	return &S3Bucket{
		client: client,
		bucket: bucket,
		prefix: strings.Trim(prefix, "/"),
	}
}

func (b *S3Bucket) fullKey(rel string) string {
	rel = strings.TrimPrefix(rel, "/")
	if b.prefix == "" {
		return rel
	}
	return b.prefix + "/" + rel
}

func (b *S3Bucket) relKey(full string) string {
	if b.prefix == "" {
		return full
	}
	return strings.TrimPrefix(full, b.prefix+"/")
}

func (b *S3Bucket) Get(ctx context.Context, key string) ([]byte, string, error) {
	full := b.fullKey(key)
	out, err := b.client.GetObject(ctx, &s3.GetObjectInput{
		Bucket: &b.bucket,
		Key:    &full,
	})
	if err != nil {
		if isS3NotFound(err) {
			return nil, "", ErrNotFound
		}
		return nil, "", fmt.Errorf("objstore: get %s: %w", full, err)
	}
	defer func() { _ = out.Body.Close() }()
	data, err := io.ReadAll(out.Body)
	if err != nil {
		return nil, "", fmt.Errorf("objstore: read %s: %w", full, err)
	}
	return data, aws.ToString(out.ETag), nil
}

func (b *S3Bucket) PutIfAbsent(ctx context.Context, key string, data []byte) (string, error) {
	full := b.fullKey(key)
	size := int64(len(data))
	out, err := b.client.PutObject(ctx, &s3.PutObjectInput{
		Bucket:        &b.bucket,
		Key:           &full,
		Body:          bytes.NewReader(data),
		ContentLength: &size,
		ContentType:   aws.String("application/octet-stream"),
		IfNoneMatch:   aws.String("*"),
	})
	if err != nil {
		if isS3Precondition(err) {
			return "", ErrPreconditionFailed
		}
		return "", fmt.Errorf("objstore: put_if_absent %s: %w", full, err)
	}
	return aws.ToString(out.ETag), nil
}

func (b *S3Bucket) PutIfMatch(ctx context.Context, key string, expectedETag string, data []byte) (string, error) {
	full := b.fullKey(key)
	size := int64(len(data))
	out, err := b.client.PutObject(ctx, &s3.PutObjectInput{
		Bucket:        &b.bucket,
		Key:           &full,
		Body:          bytes.NewReader(data),
		ContentLength: &size,
		ContentType:   aws.String("application/octet-stream"),
		IfMatch:       aws.String(expectedETag),
	})
	if err != nil {
		if isS3Precondition(err) || isS3NotFound(err) {
			return "", ErrPreconditionFailed
		}
		return "", fmt.Errorf("objstore: put_if_match %s: %w", full, err)
	}
	return aws.ToString(out.ETag), nil
}

func (b *S3Bucket) Put(ctx context.Context, key string, data []byte) (string, error) {
	full := b.fullKey(key)
	size := int64(len(data))
	out, err := b.client.PutObject(ctx, &s3.PutObjectInput{
		Bucket:        &b.bucket,
		Key:           &full,
		Body:          bytes.NewReader(data),
		ContentLength: &size,
		ContentType:   aws.String("application/octet-stream"),
	})
	if err != nil {
		return "", fmt.Errorf("objstore: put %s: %w", full, err)
	}
	return aws.ToString(out.ETag), nil
}

func (b *S3Bucket) List(ctx context.Context, prefix string) ([]ObjectMeta, error) {
	fullPrefix := b.fullKey(prefix)
	var (
		out   []ObjectMeta
		token *string
	)
	for {
		resp, err := b.client.ListObjectsV2(ctx, &s3.ListObjectsV2Input{
			Bucket:            &b.bucket,
			Prefix:            &fullPrefix,
			ContinuationToken: token,
		})
		if err != nil {
			return nil, fmt.Errorf("objstore: list %s: %w", fullPrefix, err)
		}
		for _, obj := range resp.Contents {
			out = append(out, ObjectMeta{
				Key:  b.relKey(aws.ToString(obj.Key)),
				ETag: aws.ToString(obj.ETag),
				Size: aws.ToInt64(obj.Size),
			})
		}
		if !aws.ToBool(resp.IsTruncated) || resp.NextContinuationToken == nil {
			break
		}
		token = resp.NextContinuationToken
	}
	slices.SortFunc(out, func(a, b ObjectMeta) int {
		return strings.Compare(a.Key, b.Key)
	})
	return out, nil
}

func (b *S3Bucket) Delete(ctx context.Context, key string) error {
	full := b.fullKey(key)
	_, err := b.client.DeleteObject(ctx, &s3.DeleteObjectInput{
		Bucket: &b.bucket,
		Key:    &full,
	})
	if err != nil && !isS3NotFound(err) {
		return fmt.Errorf("objstore: delete %s: %w", full, err)
	}
	return nil
}

func isS3NotFound(err error) bool {
	if _, ok := errors.AsType[*types.NoSuchKey](err); ok {
		return true
	}
	if respErr, ok := errors.AsType[*smithyhttp.ResponseError](err); ok && respErr.HTTPStatusCode() == http.StatusNotFound {
		return true
	}
	if apiErr, ok := errors.AsType[smithy.APIError](err); ok {
		return apiErr.ErrorCode() == "NoSuchKey" || apiErr.ErrorCode() == "NotFound"
	}
	return false
}

func isS3Precondition(err error) bool {
	if respErr, ok := errors.AsType[*smithyhttp.ResponseError](err); ok {
		code := respErr.HTTPStatusCode()
		if code == http.StatusPreconditionFailed || code == http.StatusConflict {
			return true
		}
	}
	if apiErr, ok := errors.AsType[smithy.APIError](err); ok {
		switch apiErr.ErrorCode() {
		case "PreconditionFailed", "ConditionalRequestConflict":
			return true
		}
	}
	return false
}
