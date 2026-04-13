<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if($_SERVER['REQUEST_METHOD']==='OPTIONS') exit;
require_once '../config/db.php'; require_once '../models/Producto.php';
$db=(new Database())->getConnection(); $p=new Producto($db); $m=$_SERVER['REQUEST_METHOD'];
switch($m){
case 'GET':
    if(isset($_GET['id'])) echo json_encode($p->getById((int)$_GET['id'])??['error'=>'No encontrado']);
    elseif(isset($_GET['bajo_stock'])) echo json_encode($p->getBajoStock()->fetchAll(PDO::FETCH_ASSOC));
    else echo json_encode($p->getAll()->fetchAll(PDO::FETCH_ASSOC)); break;
case 'POST':
    $d=json_decode(file_get_contents('php://input'),true);
    $p->nombre=$d['nombre']??''; $p->categoria_id=$d['categoria_id']??1;
    $p->stock=$d['stock']??0; $p->stock_minimo=$d['stock_minimo']??5;
    $p->precio=$d['precio']??0; $p->codigo=$d['codigo']??'';
    if($p->create()){http_response_code(201);echo json_encode(['success'=>true,'id'=>$p->id]);}
    else{http_response_code(500);echo json_encode(['error'=>'Error al crear']);} break;
case 'PUT':
    $d=json_decode(file_get_contents('php://input'),true);
    $p->id=$d['id']??0;$p->nombre=$d['nombre']??'';$p->categoria_id=$d['categoria_id']??1;
    $p->stock=$d['stock']??0;$p->stock_minimo=$d['stock_minimo']??5;$p->precio=$d['precio']??0;
    echo json_encode(['success'=>$p->update()]); break;
case 'DELETE':
    echo json_encode(['success'=>$p->delete((int)($_GET['id']??0))]); break;
default: http_response_code(405); echo json_encode(['error'=>'Método no permitido']);
}
