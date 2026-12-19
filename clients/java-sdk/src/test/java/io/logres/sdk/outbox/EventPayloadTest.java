package io.logres.sdk.outbox;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertFalse;
import static org.junit.jupiter.api.Assertions.assertTrue;

import java.time.Instant;
import java.time.InstantSource;
import java.util.Map;
import org.junit.jupiter.api.Test;
import tools.jackson.databind.JsonNode;
import tools.jackson.databind.ObjectMapper;

/**
 * EVENT and AUDIT_LOG rows against the platform's ingest (docs/platform-bug-fixes.md F13, F14):
 * a missing source is left out so the platform defaults it, a deduplication id is written only
 * when the application sets one (the row id, sent as the event's id, already makes a resend the
 * same event), and an injected clock dates the row and the audit entry.
 */
class EventPayloadTest {

    private static final ObjectMapper MAPPER = new ObjectMapper();

    @Test
    void aBlankSourceIsLeftOutForThePlatformToDefault() {
        OutboxManagerTest.CapturingDriver driver = new OutboxManagerTest.CapturingDriver();
        OutboxManager outbox = new OutboxManager(driver, "clt_1");
        outbox.createEvent(CreateEventDto.create("orders:sales:order:created", Map.of()).withSource("  "));
        outbox.createEvent(CreateEventDto.create("orders:sales:order:created", Map.of()));
        for (OutboxMessage row : driver.inserted) {
            assertFalse(MAPPER.readTree(row.payload()).has("source"), row.payload());
        }
    }

    @Test
    void noDeduplicationIdIsWrittenByDefault() {
        OutboxManagerTest.CapturingDriver driver = new OutboxManagerTest.CapturingDriver();
        OutboxManager outbox = new OutboxManager(driver, "clt_1");
        outbox.createEvent(CreateEventDto.create("orders:sales:order:created", Map.of()));
        outbox.createEvents(java.util.List.of(CreateEventDto.create("orders:sales:order:created", Map.of())));
        for (OutboxMessage row : driver.inserted) {
            assertFalse(MAPPER.readTree(row.payload()).has("deduplicationId"), row.payload());
        }
    }

    @Test
    void anExplicitDeduplicationIdIsWrittenAsGivenAndABlankOneMeansNone() {
        OutboxManagerTest.CapturingDriver driver = new OutboxManagerTest.CapturingDriver();
        OutboxManager outbox = new OutboxManager(driver, "clt_1");
        CreateEventDto base = CreateEventDto.create("orders:sales:order:shipped", Map.of());
        outbox.createEvent(base.withDeduplicationId("order-shipped:o1"));
        outbox.createEvent(base.withDeduplicationId(""));
        outbox.createEvent(base.withDeduplicationId("   "));
        outbox.createEvent(base.withDeduplicationId(null));
        assertEquals("order-shipped:o1",
                MAPPER.readTree(driver.inserted.getFirst().payload()).get("deduplicationId").asString());
        for (OutboxMessage row : driver.inserted.subList(1, 4)) {
            assertFalse(MAPPER.readTree(row.payload()).has("deduplicationId"), row.payload());
        }
    }

    @Test
    void dataStaysOneEncodedJsonDocument() {
        OutboxManagerTest.CapturingDriver driver = new OutboxManagerTest.CapturingDriver();
        new OutboxManager(driver, "clt_1").createEvent(
                CreateEventDto.create("orders:sales:order:created", Map.of("orderId", "o1")));
        JsonNode data = MAPPER.readTree(driver.inserted.getFirst().payload()).get("data");
        // Encoded once (the platform unwraps it at ingest, F13): a string holding the object,
        // never a string holding a string.
        assertTrue(data.isString());
        assertTrue(MAPPER.readTree(data.asString()).isObject());
    }

    @Test
    void thePlatformsOwnClientCodeIsLeftOut() {
        OutboxManagerTest.CapturingDriver driver = new OutboxManagerTest.CapturingDriver();
        OutboxManager outbox = new OutboxManager(driver, "clt_1");
        outbox.createEvent(CreateEventDto.create("orders:sales:order:created", Map.of())
                .withClientCode(OutboxManager.PLATFORM_CLIENT_CODE));
        outbox.createAuditLog(CreateAuditLogDto.create("Order", "o1", "place")
                .withClientCode(OutboxManager.PLATFORM_CLIENT_CODE));
        for (OutboxMessage row : driver.inserted) {
            assertFalse(MAPPER.readTree(row.payload()).has("clientCode"), row.payload());
        }

        outbox.createEvent(CreateEventDto.create("orders:sales:order:created", Map.of()).withClientCode("acme"));
        assertEquals("acme", MAPPER.readTree(driver.inserted.get(2).payload()).get("clientCode").asString());
    }

    @Test
    void anInjectedClockDatesTheRowAndTheAuditEntry() {
        Instant now = Instant.parse("2026-10-13T09:00:00.250Z");
        OutboxManagerTest.CapturingDriver driver = new OutboxManagerTest.CapturingDriver();
        OutboxManager outbox = new OutboxManager(driver, "clt_1", InstantSource.fixed(now));
        outbox.createAuditLog(CreateAuditLogDto.create("Order", "o1", "place"));
        OutboxMessage row = driver.inserted.getFirst();
        assertEquals(now, row.createdAt());
        assertEquals(now, row.updatedAt());
        assertEquals("2026-10-13T09:00:00.250Z",
                MAPPER.readTree(row.payload()).get("performedAt").asString());
    }
}
