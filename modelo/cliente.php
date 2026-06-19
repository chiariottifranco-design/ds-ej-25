<?php

class Cliente{
    public $Nombre;
    public $Apellido;
    public $Pedidos = [];

    public function MostrarCliente(){
        echo 'Cliente: ' . $this->Apellido . ', ' . $this->Nombre . '<br>';
        echo '------------------------------<br>';
        echo 'Pedidos: <br><br>';

        foreach ($this->Pedidos as $p){
            echo 'Numero: ' . $p->Numero . ' --- Fecha: ' . $p->Fecha . '<br><br>';

            foreach($p->Productos as $pr){
                echo 'Producto: ' . $pr->Nombre . '  ' . $pr->Precio . ' -  Stock: ' . $pr->Stock . '<br><br>';
            }

        }
        
        
    }
}