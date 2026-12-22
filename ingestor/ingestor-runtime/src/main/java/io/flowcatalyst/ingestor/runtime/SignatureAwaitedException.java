package io.flowcatalyst.ingestor.runtime;

/**
 * A payload's detached signature has not arrived yet: the exchange ends without the payload being
 * moved, and the next poll reads it again. Not a failure of the source or the platform.
 */
final class SignatureAwaitedException extends Exception {

  private static final long serialVersionUID = 1L;

  SignatureAwaitedException(String message) {
    super(message);
  }
}
