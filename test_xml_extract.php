<?php
// Test XML text extraction

$xmlContent = '<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p><w:r><w:t>Test content here</w:t></w:r></w:p></w:body></w:document>';

echo "=== Testing XML Text Extraction ===\n\n";

libxml_use_internal_errors(true);
$xml = new SimpleXMLElement($xmlContent, LIBXML_NOCDATA);
libxml_clear_errors();

$ns = $xml->getNamespaces(true);
echo "Namespaces: \n";
foreach ($ns as $k => $v) {
    echo "  $k => $v\n";
}

echo "\nAttempt 1: Using namespace parameter in children()\n";
$w_ns = $ns['w'];
var_dump($w_ns);

$body = $xml->children($w_ns);
echo "Body children count: " . count($body->children()) . "\n";

foreach ($body as $element) {
    echo "Body element: " . $element->getName() . "\n";
    $p = $element;
    var_dump($p);
    
    foreach ($p as $run_elem) {
        echo "  P element: " . $run_elem->getName() . "\n";
        var_dump($run_elem);
    }
}

echo "\n\nAttempt 2: Direct access\n";
foreach ($xml->children($w_ns)->p as $p) {
    echo "Found p: " . $p->getName() . "\n";
    var_dump($p);
}

echo "\n\nAttempt 3: XPath\n";
$results = $xml->xpath('//w:t');
echo "XPath results: " . count($results) . " elements\n";
foreach ($results as $t) {
    echo "Text: " . (string)$t . "\n";
}
?>
