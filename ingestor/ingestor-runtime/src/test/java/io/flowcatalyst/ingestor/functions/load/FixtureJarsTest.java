package io.flowcatalyst.ingestor.functions.load;

import static org.assertj.core.api.Assertions.assertThat;

import java.nio.file.Files;
import java.nio.file.Path;
import java.util.jar.JarFile;
import org.junit.jupiter.api.Test;
import org.junit.jupiter.api.io.TempDir;

class FixtureJarsTest {

    /// A function's version is found by the digest of its jar, so a jar built twice must be the same jar.
    @Test
    void aJarDoesNotDependOnWhenItIsBuilt(@TempDir Path dir) throws Exception {
        Path first = build(dir.resolve("a.jar"));
        Thread.sleep(2100); // a jar keeps its entries' times to two seconds
        Path second = build(dir.resolve("b.jar"));

        assertThat(Files.readAllBytes(second)).isEqualTo(Files.readAllBytes(first));
        try (JarFile jar = new JarFile(first.toFile())) {
            assertThat(jar.getManifest().getMainAttributes().getValue("Ingestor-Function-Api")).isEqualTo("1");
        }
    }

    private static Path build(Path target) {
        return FixtureJars.builder()
                .source("fixture.A", "package fixture; public class A {}")
                .manifestAttribute("Ingestor-Function-Api", "1")
                .build(target);
    }
}
