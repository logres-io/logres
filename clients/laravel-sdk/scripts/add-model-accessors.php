<?php

declare(strict_types=1);

/**
 * Run after `jane-openapi generate`. Jane 8 models have public typed
 * properties only; this adds back the getX()/setX()/isInitialized() methods
 * the SDK's models have always had. A getter of a field the answer did not
 * carry returns null (reading the property itself would be an Error).
 */

require __DIR__ . '/../vendor/autoload.php';

$type = static function (?ReflectionType $t): string {
    if ($t === null) {
        return '';
    }
    $name = static fn (ReflectionNamedType $n): string => ($n->isBuiltin() ? '' : '\\') . $n->getName();
    if ($t instanceof ReflectionUnionType) {
        return implode('|', array_map($name, $t->getTypes()));
    }
    /** @var ReflectionNamedType $t */
    $nullable = $t->allowsNull() && !in_array($t->getName(), ['mixed', 'null'], true);

    return ($nullable ? '?' : '') . $name($t);
};

$count = 0;
foreach (glob(__DIR__ . '/../src/Generated/Model/*.php') as $file) {
    $class = new ReflectionClass('Logres\\Generated\\Model\\' . basename($file, '.php'));
    $source = rtrim(file_get_contents($file));
    if ($class->hasMethod('isInitialized')) {
        continue;
    }

    $methods = "    public function isInitialized(\$property): bool\n    {\n"
        . "        return array_key_exists(\$property, get_object_vars(\$this));\n    }\n";
    foreach ($class->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
        // Declared in the class itself, not by the additional-properties trait.
        if (!preg_match('/^    public [^\n$]*\$' . $property->getName() . '\b/m', $source)) {
            continue;
        }
        $name = $property->getName();
        $accessor = ucfirst($name);
        $hint = $type($property->getType());
        $return = $hint === '' ? '' : ': ' . $hint;
        $param = $hint === '' ? '' : $hint . ' ';
        preg_match('/@var\s+(.+)$/m', (string) $property->getDocComment(), $var);
        $doc = isset($var[1]) ? trim($var[1]) : 'mixed';

        $methods .= "    /**\n     * @return {$doc}\n     */\n"
            . "    public function get{$accessor}(){$return}\n    {\n        return \$this->{$name} ?? null;\n    }\n"
            . "    /**\n     * @param {$doc} \${$name}\n     */\n"
            . "    public function set{$accessor}({$param}\${$name}): self\n    {\n"
            . "        \$this->{$name} = \${$name};\n\n        return \$this;\n    }\n";
    }

    file_put_contents($file, substr($source, 0, -1) . $methods . '}');
    $count++;
}

echo "Added accessors to {$count} models.\n";
