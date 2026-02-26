# Extract individual diagrams from DIAGRAMS_COMPLETE.xml
$filePath = "C:\xampp\htdocs\aplikasi-digital\DIAGRAMS_COMPLETE.xml"

# Read the XML file
[xml]$xml = Get-Content $filePath

# Get all diagrams
$diagrams = $xml.mxfile.diagram

# Define output file mapping
$diagramMap = @{
    0 = "USE_CASE_DIAGRAM.xml"
    1 = "DFD_LEVEL_0.xml"
    2 = "DFD_LEVEL_1.xml"
    3 = "DATABASE_ERD.xml"
    4 = "FLOWCHART_ADMIN.xml"
}

$counter = 0
foreach ($diagram in $diagrams) {
    $outputFile = $diagramMap[$counter]
    
    # Create new XML document
    $newXml = New-Object System.Xml.XmlDocument
    
    # Add XML declaration and mxfile root
    $xmlDecl = $newXml.CreateXmlDeclaration("1.0", "UTF-8", $null)
    $newXml.AppendChild($xmlDecl) | Out-Null
    
    $mxfileNode = $newXml.CreateElement("mxfile")
    $mxfileNode.SetAttribute("host", "Electron")
    $mxfileNode.SetAttribute("agent", "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) draw.io/24.0.0 Chrome/120.0.6039.179 Electron/29.0.0 Safari/537.36")
    $mxfileNode.SetAttribute("version", "24.0.0")
    
    # Import the diagram node
    $importedDiagram = $newXml.ImportNode($diagram, $true)
    $mxfileNode.AppendChild($importedDiagram) | Out-Null
    
    $newXml.AppendChild($mxfileNode) | Out-Null
    
    # Save to file
    $outputPath = "C:\xampp\htdocs\aplikasi-digital\$outputFile"
    $newXml.Save($outputPath)
    
    Write-Host "✓ Extracted: $outputFile (Diagram: $($diagram.name))"
    $counter++
}

Write-Host "`nSelesai! Semua diagram sudah diekstrak."
