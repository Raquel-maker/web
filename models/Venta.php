<?php
class Venta {
    private $conn;
    public function __construct($db){$this->conn=$db;}
    public function registrar($cliente, array $items){
        $total=array_reduce($items,fn($s,$i)=>$s+$i['precio_unitario']*$i['cantidad'],0);
        $this->conn->beginTransaction();
        try {
            $this->conn->prepare("INSERT INTO ventas(cliente,total)VALUES(?,?)")->execute([$cliente,$total]);
            $vid=$this->conn->lastInsertId();
            foreach($items as $i){
                $sub=$i['precio_unitario']*$i['cantidad'];
                $this->conn->prepare("INSERT INTO detalle_ventas(venta_id,producto_id,cantidad,precio_unitario,subtotal)VALUES(?,?,?,?,?)")->execute([$vid,$i['producto_id'],$i['cantidad'],$i['precio_unitario'],$sub]);
                $s=$this->conn->prepare("UPDATE productos SET stock=stock-? WHERE id=? AND stock>=?");
                $s->execute([$i['cantidad'],$i['producto_id'],$i['cantidad']]);
                if($s->rowCount()===0) throw new Exception("Stock insuficiente: #{$i['producto_id']}");
            }
            $this->conn->commit();
            return ['success'=>true,'venta_id'=>$vid,'total'=>$total];
        } catch(Exception $e){ $this->conn->rollBack(); return ['success'=>false,'error'=>$e->getMessage()]; }
    }
    public function getHistorial($l=50){
        $stmt=$this->conn->prepare("SELECT v.*,COUNT(d.id) AS num_items FROM ventas v LEFT JOIN detalle_ventas d ON v.id=d.venta_id GROUP BY v.id ORDER BY v.fecha DESC LIMIT ?");
        $stmt->bindValue(1,(int)$l,PDO::PARAM_INT); $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
