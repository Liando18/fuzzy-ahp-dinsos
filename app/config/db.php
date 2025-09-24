<?php

class DB
{
    public const HOST = "localhost";
    public const USER = "root";
    public const PASS = "root";
    public const DB = "fahp_irvan";

    public $con;

    public function __construct()
    {
        $this->con = mysqli_connect(
            self::HOST,
            self::USER,
            self::PASS,
            self::DB
        );

        if (!$this->con) {
            # code...
            echo "<script> alert('Gagal terkoneksi ke database server') </script>";
        }
    }
}
