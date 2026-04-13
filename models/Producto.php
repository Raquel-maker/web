<?php
class Producto {
    private $conn, $table='productos';
    public $id,$nombre,$categoria_id,$stock,$stock_minimo,$precio,$codigo;
    public function __construct($db){$this->conn=$db;}
    public function getAll(){
        $stmt=$this->conn->prepare("SELECT p.*,c.nombre AS categoria FROM {$this->table} p LEFT JOIN categorias c ON p.categoria_id=c.id WHERE p.activo=1 ORDER BY p.nombre");
        $stmt->execute(); return $stmt;
    }
    public function getById($id){
        $stmt=$this->conn->prepare("SELECT p.*,c.nombre AS categoria FROM {$this->table} p LEFT JOIN categorias c ON p.categoria_id=c.id WHERE p.id=:id LIMIT 1");
        $stmt->bindParam(':id',$id); $stmt->execute(); return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function create(){
        $stmt=$this->conn->prepare("INSERT INTO {$this->table}(nombre,categoria_id,stock,stock_minimo,precio,codigo) VALUES(:n,:c,:s,:m,:p,:k)");
        $this->nombre=htmlspecialchars(strip_tags($this->nombre));
        $stmt->execute([':n'=>$this->nombre,':c'=>$this->categoria_id,':s'=>$this->stock,':m'=>$this->stock_minimo,':p'=>$this->precio,':k'=>$this->codigo]);
        $this->id=$this->conn->lastInsertId(); return true;
    }
    public function update(){
        $stmt=$this->conn->prepare("UPDATE {$this->table} SET nombre=:n,categoria_id=:c,stock=:s,stock_minimo=:m,precio=:p WHERE id=:id");
        return $stmt->execute([':n'=>$this->nombre,':c'=>$this->categoria_id,':s'=>$this->stock,':m'=>$this->stock_minimo,':p'=>$this->precio,':id'=>$this->id]);
    }
    public function delete($id){
        $stmt=$this->conn->prepare("UPDATE {$this->table} SET activo=0 WHERE id=:id");
        $stmt->bindParam(':id',$id); return $stmt->execute();
    }
    public function getBajoStock(){
        $stmt=$this->conn->prepare("SELECT p.*,c.nombre AS categoria FROM {$this->table} p LEFT JOIN categorias c ON p.categoria_id=c.id WHERE p.stock<=p.stock_minimo AND p.activo=1");
        $stmt->execute(); return $stmt;
    }
}
