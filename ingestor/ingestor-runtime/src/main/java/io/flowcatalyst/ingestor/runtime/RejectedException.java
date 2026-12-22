package io.flowcatalyst.ingestor.runtime;

import io.flowcatalyst.ingestor.contract.JobResult;
import java.io.IOException;
import java.util.List;

/**
 * The platform answered a call with a client error that sending it again will not change, such as a
 * report it finds invalid. A report that is rejected is dropped, not kept for the next round: kept,
 * it would be refused every round and nothing after it would ever be reported.
 */
public final class RejectedException extends IOException {

  private static final long serialVersionUID = 1L;

  private final int status;

  private final transient List<JobResult> records;

  /**
   * Creates the exception.
   *
   * @param message what the platform said, without a secret
   * @param status the HTTP status
   */
  public RejectedException(String message, int status) {
    this(message, status, List.of());
  }

  /**
   * Creates the exception for a jobs request the platform answered, refusing some of its records.
   *
   * @param message what the platform said, without a secret
   * @param status the HTTP status
   * @param records the results of the records refused; the others were taken
   */
  RejectedException(String message, int status, List<JobResult> records) {
    super(message);
    this.status = status;
    this.records = List.copyOf(records);
  }

  /** The records refused one by one; empty when the whole request was. */
  List<JobResult> records() {
    return records == null ? List.of() : records;
  }

  /**
   * The status.
   *
   * @return the HTTP status
   */
  public int status() {
    return status;
  }
}
