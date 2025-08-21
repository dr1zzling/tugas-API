<?php 

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: *");
header("Access-Control-Allow-Headers: *");

include('helper.php');

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS"){
    http_response_code(200);
    exit();

}

if($_SERVER["REQUEST_METHOD"] == 'POST'){
    include("../../connect.php");

    $input = json_decode(file_get_contents("php://input"));

    $namaJurusan = $input->namaJurusan;
    $guruJurusan = $input->guruJurusan;
   

    if($namaJurusan == "" || $guruJurusan == "" ){
        $array_api = json_response(200, "isi tidak boleh kosong");

    }else {
        $store = $connect->query("INSERT INTO users(namaJurusan, guruJurusan) VALUES ('$namaJurusan', '$guruJurusan')");
        $array_api = json_response(200, "Data berhasil ditambah");

    }
}   else{
    $array_api = json_response(405, "Method salah");
}

    echo json_encode($array_api);

?>