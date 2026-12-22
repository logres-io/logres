package io.flowcatalyst.ingestor.runtime;

/**
 * A file or object source's detached signature file is not there, or is empty. It may still be on
 * its way, so the payload is left where it is for a time ({@link IngestionRoute#SIGNATURE_WAIT})
 * before it is rejected as this.
 */
final class SidecarMissingException extends SignatureRejectedException {

  private static final long serialVersionUID = 1L;

  SidecarMissingException(String message) {
    super(message);
  }

  SidecarMissingException(String message, Throwable cause) {
    super(message, cause);
  }
}
