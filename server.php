<?php 

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
date_default_timezone_set('Asia/Ho_Chi_Minh');
include("dbConfig.php");
include("server_func.php");
// include("sendEmail.php");

$dataGet = $_POST['dataGet'] ?? '';

if (empty($dataGet)) {
    echo json_encode(['status'=>'error','msg'=>'Không nhận được dữ liệu']);
    exit;
}

$myJson = json_decode($dataGet);

if (json_last_error() !== JSON_ERROR_NONE || !isset($myJson->req)) {
    echo json_encode([
        'status'=>'error',
        'msg'=>'JSON không hợp lệ'
    ]);
    exit;
}

$req = $myJson->req;
switch ($req) {
	case 'UPDATE_TEN_DU_AN':
		updateTenDuAn($conn);
		break;
	case 'UPDATE_TEN_NHAN_VIEN':
		updateTenNhanVien($conn);
		break;
	case 'SAVE_BAO_CAO_NGAY':
		saveBaoCaoNgay($conn, $myJson);
		break;
	case 'XOA_ID':
		xoa($conn, $myJson);
		break;
	case 'SEARCH_DU_AN':
			searchDuAn($conn, $myJson);
			break;
	case 'SEARCH_NHAN_VIEN':
			searchNhanVien($conn, $myJson);
			break;
			default:
			echo json_encode([]);
			break;
	}

 ?>