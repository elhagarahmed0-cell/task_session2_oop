<?php
class newProduct{
    public string $name;
    public int $price;
    public string $description;
    public string $image;

    public function uploadImage($image){
        $this->image=$image;
    }

    public function calcPrice($price){
        return $this->price=$price;
    }

}


class Book extends newProduct{
    private array $publisher; 
    public $writer;
    public $color;
    public $supplier;

    public function setPulisher($publisher){
        $this->publisher=$publisher;
    }
    
    public function showPublisher() {
        $publishers=$this->publisher;
        foreach( $publishers as  $publisher){
            echo "<ul> <li> $publisher</li> </ul> ";
        }
    }

    public function ChoosePublisher(){
        $publishers=$this->publisher;
        return $publishers[rand(0,2)] ;
        
    }
    
}


class BabyCar extends newProduct{
    public $age;
    public $weight;
    private array $materials;
    private $specialTax=8;
    
    public function setMaterials($materials){
        $this->materials=$materials;
    }
    public function displayMaterials(){
        $materials=$this->materials;
        foreach( $materials as  $material){
            echo "<ul> <li> $material</li> </ul> ";
        }
    }
    
    
    public function finalPrice() {
        $totalPrice=$this->price+$this->price * ($this->specialTax/100);
        return $totalPrice;
    }


    
}






$pro=new newProduct();
$pro->uploadImage("img/41kVQXrN6TL._AC_SX679_.jpg");
echo $pro->calcPrice(4000);


$book=new Book();
$book->setPulisher(["ahmed","ali","saad"]);
$book->showPublisher();
print_r($book->ChoosePublisher());

$book->writer="ahmed";
$book->color="red";
$book->supplier="ahmed";

$Car=new BabyCar();
$Car->setMaterials(["car1","car2","car3"]);
$Car->displayMaterials();
$Car->price=1000;
echo $Car->finalPrice();



echo "<pre>";
var_dump($Car)










































?>