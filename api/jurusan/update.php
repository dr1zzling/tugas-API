<?php
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");

include("helper.php");

if ($_SERVER["REQUEST_METHOD"] == 'PUT') {
    include("../../connect.php");


    if (isset($_GET['id'])) {
        if ($_GET['id'] != "") {
            $id = $_GET['id'];

            $search_id = $connect->query("SELECT * FROM users WHERE id = '$id'");
            $user = $search_id->fetch_assoc();

            if ($user == null) {
                $array_api = response_json(404, "id tidak ditemukan");
            } else {
                $input = json_decode(file_get_contents("php://input"));

                $namaJurusan = $input->namaJurusan;
                $guruJurusan = $input->guruJurusan;

                if ($namaJurusan == "" || $guruJurusan == "") {
                    $array_api = json_response(400, "isi tidak boleh kosong");
                } else {
                    $delete = $connect->query("UPDATE users SET namaJurusan = '$namaJurusan', guruJurusan = '$guruJurusan' WHERE id  = '$id'");
                    $array_api = json_response(200, "data berhasil diubah");
                }
            }
        } else {
            $array_api = json_response(400, "id tidak boleh kosong");
        }
    } else {
        $array_api = json_response(400, "masukkan kolom id");
    }
} else {
    $array_api = json_response(405, "metode tidak diizinkan");
}

echo json_encode($array_api);