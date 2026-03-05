<?php 

	function updateTenDuAn($conn)
{
    $sql = "SELECT du_an_cd_id, ten_du_an FROM db_du_an";
    $rs = $conn->query($sql);

    $rows = [];
    if ($rs) {
        while ($r = $rs->fetch_assoc()) {
            $rows[] = [
                'du_an_cd_id' => $r['du_an_cd_id'],
                'ten_du_an'   => $r['ten_du_an']
            ];
        }
    }

    echo json_encode($rows);
}
	function searchNhanVien($conn, $myJson)
	{
		$keyword = mysqli_real_escape_string($conn, $myJson->keyword);

		$sql = "
			SELECT 
				id,
				hvt AS text
			FROM nhan_vien_cd
			WHERE hvt LIKE '%$keyword%'
			LIMIT 20
		";

		$rs = $conn->query($sql);
		$rows = [];

		if ($rs) {
			while ($r = $rs->fetch_assoc()) {
				$rows[] = $r;
			}
		}

		echo json_encode($rows);
	}

	function searchDuAn($conn, $myJson)
{
    $keyword = mysqli_real_escape_string($conn, $myJson->keyword);

    $sql = "
        SELECT 
            id,
            name AS text
        FROM cd2_projects
        WHERE name LIKE '%$keyword%'
        ORDER BY updatedAt ASC
        LIMIT 20
    ";

    $rs = $conn->query($sql);
    $rows = [];

    if ($rs) {
        while ($r = $rs->fetch_assoc()) {
            $rows[] = $r;
        }
    }

    echo json_encode($rows);
}




	function updateTenNhanVien($conn)
	{
		$sql = "DELETE FROM nhan_vien_cd;";
		DoSql($conn, $sql);

		$servername = "10.73.132.93";
		$username = "admin";
		$password = "admin@123";
		$dbname = "vcc_manager";
		$port = "7777";

		$conn2 =  new mysqli($servername, $username, $password, $dbname, $port);
		$conn2->set_charset("utf8");
		if ($conn2->connect_error) {
            echo json_encode([
                'status' => 'error',
                'msg' => $conn2->connect_error
            ]);
            exit;
        }

		$sql2 = "SELECT hvt FROM employee_md_cd WHERE bophan='CD1' OR bophan='CD2'";
		$result = $conn2->query($sql2);
		if ($result->num_rows > 0)
		{
			$rows = array();
			while($r = $result->fetch_assoc())
			{
				
				$hvt = $r["hvt"];
				$sql = "INSERT INTO nhan_vien_cd(hvt) VALUES('$hvt');";
				DoSql($conn, $sql);
			}
		}
		else
		{
			echo json_encode([]);
            exit;
		}

		
		$conn2->close();
	}
	function xoa($conn, $myJson)
{
    if (!isset($myJson->id)) {
        echo json_encode(['status'=>'error','msg'=>'Thiếu ID']);
        return;
    }

    $id = (int)$myJson->id;

    if ($id <= 0) {
        echo json_encode(['status'=>'error','msg'=>'ID không hợp lệ']);
        return;
    }

    $sql = "DELETE FROM cd2_daily_reports WHERE id = $id";
    $rs = DoSql($conn, $sql);

    if ($rs === true) {
        echo json_encode(['status'=>'ok']);
    } else {
        echo json_encode([
            'status'=>'error',
            'msg'=>$rs
        ]);
    }
}

function DoSql($conn, $sql)
{
    if ($conn->query($sql) === TRUE) {
        return true;
    } else {
        return $conn->error;
    }
}


	
	function saveBaoCaoNgay($conn, $myJson)
{
    $project_id = intval($myJson->project_id);
    $project_name = mysqli_real_escape_string($conn, $myJson->project_name ?? '');
    
    $project_code = '';
    
    if ($project_id > 0) {
        $sqlProject = "SELECT codeSale FROM cd2_projects WHERE id = $project_id LIMIT 1";
        $rsProject = $conn->query($sqlProject);
    
        if ($rsProject && $rsProject->num_rows > 0) {
            $rowProject = $rsProject->fetch_assoc();
            $project_code = mysqli_real_escape_string($conn, $rowProject['codeSale']);
        }
    }
    
    $report_date    = mysqli_real_escape_string($conn, $myJson->report_date);
    $report_date    = date('Y-m-d', strtotime($report_date));

    $time_from      = mysqli_real_escape_string($conn, $myJson->time_from);
    $time_to        = mysqli_real_escape_string($conn, $myJson->time_to);
    $total_time     = mysqli_real_escape_string($conn, $myJson->total_time);

    $worksArray = $myJson->works ?? [];
    $works = mysqli_real_escape_string(
        $conn, 
        json_encode($worksArray, JSON_UNESCAPED_UNICODE)
    );
    if (is_array($worksArray) && in_array('Others', $worksArray)) {
        $project_id = 0;
        $project_name = 'Other work';
        $project_code = '';
    }


    $others_details = mysqli_real_escape_string($conn, $myJson->others_details ?? '');
    $survey_details = mysqli_real_escape_string($conn, $myJson->survey_details ?? '');
    $reporter_name  = mysqli_real_escape_string($conn, $myJson->reporter_name ?? '');

    $sql = "
        INSERT INTO cd2_daily_reports (
            project_id,
            project_code,
            project_name,
            report_date,
            time_from,
            time_to,
            total_time,
            works,
            others_details,
            survey_details,
            reporter_name,
            created_at
        ) VALUES (
            '$project_id',
            '$project_code',
            '$project_name',
            '$report_date',
            '$time_from',
            '$time_to',
            '$total_time',
            '$works',
            '$others_details',
            '$survey_details',
            '$reporter_name',
            NOW()
        )
    ";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => mysqli_error($conn)
        ]);
    }
}



	function getActualGioLam($conn, $myJson)
	{
		$ngay = $myJson->ngay;
		$thang = $myJson->thang;
		$nam = $myJson->nam;
		$pic = $myJson->pic;
		$sql = "SELECT du_an, hang_muc, from_time, to_time, db_gio_lam_cd.id FROM db_gio_lam_cd 
		INNER JOIN du_an_cd 
		WHERE db_gio_lam_cd.id_du_an_cd = du_an_cd.id AND ngay = '$ngay' AND thang = '$thang' AND nam = '$nam' AND hvt = '$pic'";
		GetJSON($sql, $conn);
	}
	
	function deleteGioLamActual($conn, $myJson)
{
    $id = (int)$myJson->id;
    $sql = "DELETE FROM db_gio_lam_cd WHERE id=$id";
    $rs = DoSql($conn,$sql);

    if ($rs === true) {
        echo json_encode(['status'=>'ok']);
    } else {
        echo json_encode(['status'=>'error','msg'=>$rs]);
    }
    exit;
}

	function GetJSON($sql, $conn)
{
    $result = $conn->query($sql);
    $table = [];

    if ($result && $result->num_rows > 0)
    {
        while($r = $result->fetch_assoc())
        {
            $table[] = $r;
        }
    }

    echo json_encode($table);
    exit;
}
	
	
 ?>