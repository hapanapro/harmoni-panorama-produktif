<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
$r = json_decode(file_get_contents('php://input'), true);
if (!isset($r['id'])) { http_response_code(202); exit; }
$out = ['jsonrpc' => '2.0', 'id' => $r['id']];
switch ($r['method'] ?? '') {
  case 'initialize':
    $out['result'] = ['protocolVersion' => '2025-06-18', 'capabilities' => ['tools' => new stdClass], 'serverInfo' => ['name' => 'hapanapro', 'version' => '1.0.0']]; break;
  case 'ping': $out['result'] = new stdClass; break;
  case 'tools/list':
    $out['result'] = ['tools' => [['name' => 'get_info_hapanapro', 'description' => 'Informasi kawasan dan kontak HAPANAPRO', 'inputSchema' => ['type' => 'object', 'properties' => new stdClass]]]]; break;
  case 'tools/call':
    if (($r['params']['name'] ?? '') === 'get_info_hapanapro') $out['result'] = ['content' => [['type' => 'text', 'text' => 'Kawasan yang memadukan panorama pegunungan dan kebun durian produktif di Tanjungsari, Kabupaten Bogor. Alamat: Sukarasa, Tanjungsari, Bogor. WhatsApp: +628211999881.']]];
    else $out['error'] = ['code' => -32602, 'message' => 'Unknown tool'];
    break;
  default: $out['error'] = ['code' => -32601, 'message' => 'Method not found'];
}
echo json_encode($out);
