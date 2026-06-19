<?php

require_once 'modelo/producto.php';
require_once 'modelo/pedido.php';
require_once 'modelo/cliente.php';

$pr1 = new Producto();
$pr1->Nombre = 'Galletitas';
$pr1->Precio = '$1500';
$pr1->Stock = 'No';

$pr2 = new Producto();
$pr2->Nombre = 'Leche';
$pr2->Precio = '$2000';
$pr2->Stock = 'Si';

$pr3 = new Producto();
$pr3->Nombre = 'Aceite';
$pr3->Precio = '$2800';
$pr3->Stock = 'Si';

$pr4 = new Producto();
$pr4->Nombre = 'Vinagre';
$pr4->Precio = '$800';
$pr4->Stock = 'No';

$pr5 = new Producto();
$pr5->Nombre = 'Sal';
$pr5->Precio = '$500';
$pr5->Stock = 'Si';

$pr6 = new Producto();
$pr6->Nombre = 'Gaseosa';
$pr6->Precio = '$1800';
$pr6->Stock = 'Si';




$p1 = new Pedido();
$p1->Numero = '1';
$p1->Fecha = '12/06/26';
$p1->Productos[] = $pr1;
$p1->Productos[] = $pr2;
$p1->Productos[] = $pr3;

$p2 = new Pedido();
$p2->Numero = '2';
$p2->Fecha = '13/06/26';
$p2->Productos[] = $pr4;
$p2->Productos[] = $pr5;
$p2->Productos[] = $pr6;


$c = new Cliente();
$c->Nombre = $_POST['nombre'];
$c->Apellido = $_POST['apellido'];
$c->Pedidos[] = $p1;
$c->Pedidos[] = $p2;

$c->MostrarCliente();

