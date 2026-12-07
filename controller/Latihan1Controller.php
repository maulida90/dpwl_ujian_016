<?php

require_once __DIR__ . '/../model/Latihan1Model.php';

class Latihan1Controller
{
  public function index()
  {
    $model = new Latihan1Model();
    $datamhs = $model->getAllMhs();

    require __DIR__ . '/../view/latihan1view.php';
  }
}
