package io.flowcatalyst.ingestor.runtime;

import java.io.IOException;

/**
 * The platform answered a jobs request, and could not store a record's payload for now ({@code
 * PAYLOAD_STORE_UNAVAILABLE}): the record is to be sent again, so the source keeps its payload. It
 * is not a {@link PlatformUnavailableException}: only payloads too large for the database fail, so
 * it does not hold the other ingestions.
 */
final class PayloadStoreUnavailableException extends IOException {

  private static final long serialVersionUID = 1L;

  /** How a record's error starts when its payload could not be stored for now. */
  static final String CODE = "PAYLOAD_STORE_UNAVAILABLE";

  PayloadStoreUnavailableException(String message) {
    super(message);
  }
}
