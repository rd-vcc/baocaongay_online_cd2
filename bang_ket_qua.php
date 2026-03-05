<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Báo cáo ngày</title>
	<script src="jquery-3.4.1.js"></script>

	<style>
	table {
	  font-family: Arial, Helvetica, sans-serif;
	  border-collapse: collapse;
	  width: 100%;
	}

	th, td {
	  border: 1px solid #ddd;
	  padding: 10px;
	  text-align: left;
	}

	th {
		background: #e3f2fd;     
		color: #0d47a1;          
		font-weight: 600;
	}

	tr:nth-child(even){background-color: #f2f2f2;}
	tr:hover {background-color: #ddd;}

	button {
	  padding: 6px 12px;
	  border: none;
	  background: #e53935;
	  color: #fff;
	  border-radius: 4px;
	  cursor: pointer;
	}

	button:hover {
	  background: #c62828;
	}

	.pagination {
	display: flex;
	justify-content: center;
	align-items: center;
	gap: 6px;
	margin-top: 25px;
	flex-wrap: wrap;
}

.pagination a,
.pagination span {
	min-width: 36px;
	padding: 8px 12px;
	text-align: center;
	border-radius: 6px;
	font-weight: 500;
	font-size: 14px;
	transition: all 0.2s ease;
	border: 1px solid #d0d7de;
}

.pagination a {
	background: #ffffff;
	color: #1976d2;
	text-decoration: none;
}

.pagination a:hover {
	background: #1976d2;
	color: #ffffff;
	border-color: #1976d2;
	transform: translateY(-1px);
}

.pagination span.current {
	background: linear-gradient(135deg, #1976d2, #0d47a1);
	color: #ffffff;
	border: 1px solid #0d47a1;
	font-weight: 600;
	box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
	</style>

<script>
function xoa(btn)
{
	if(!confirm('Bạn chắc chắn muốn xoá?')) return;

	var arr = {
		req: "XOA_ID",
		id: btn.id
	};

	$.ajax({
		url : "server.php",
		type : "post",
		dataType:"json",
		data : { dataGet: JSON.stringify(arr) },
		success: function(res){
			if(res.status === 'ok'){
				$(btn).closest("tr").fadeOut(300, function(){
					$(this).remove();
				});
			} else {
				alert('Xoá thất bại');
			}
		},
		error: function(){
			alert('Lỗi kết nối server');
		}
	})
}
</script>
</head>

<body>

<?php 
include("dbConfig.php");

// ===== PHÂN TRANG =====
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

// Đếm tổng bản ghi
$countSql = "SELECT COUNT(*) as total FROM cd2_daily_reports";
$countResult = $conn->query($countSql);
$totalRow = $countResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$totalPages = ceil($totalRecords / $limit);

// ===== LẤY DỮ LIỆU =====
$sql = "SELECT 
            id,
            report_date,
            reporter_name,
            works,
            project_name,
            total_time
        FROM cd2_daily_reports
        ORDER BY report_date DESC, created_at DESC
        LIMIT $limit OFFSET $offset";

$result = $conn->query($sql);
$stt = $offset + 1;
?>

<table>
	<thead>
		<tr>
			<th>STT</th>
			<th>Ngày</th>
			<th>Họ và tên</th>
			<th>Công việc</th>
			<th>Tên dự án</th>
			<th>Số giờ làm</th>
			<th>Hành động</th>
		</tr>
	</thead>
	
<tbody>

<?php 
if ($result && $result->num_rows > 0) {
    while ($r = $result->fetch_assoc()) {

        $worksArr = json_decode($r['works'], true);
        $worksText = is_array($worksArr) 
            ? implode(', ', $worksArr) 
            : $r['works'];

        echo "<tr>";
		echo "<td>".$stt++."</td>";
        echo "<td>".htmlspecialchars($r['report_date'])."</td>";
        echo "<td>".htmlspecialchars($r['reporter_name'])."</td>";
        echo "<td>".htmlspecialchars($worksText)."</td>";
        echo "<td>".htmlspecialchars($r['project_name'])."</td>";
        echo "<td>".htmlspecialchars($r['total_time'])."</td>";
        echo "<td>
                <button 
                    id='".htmlspecialchars($r['id'])."' 
                    onclick='xoa(this)'
                >Xoá</button>
              </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7' style='text-align:center'>Chưa có dữ liệu</td></tr>";
}
?>

</tbody>
</table>

<!-- ===== PHÂN TRANG HIỂN THỊ ===== -->
<div class="pagination" style="margin-top:20px; text-align:center;">
<?php
if ($totalPages > 1) {

    // Nút Trước
    if ($page > 1) {
        echo "<a href='?page=".($page-1)."'>← Trước</a>";
    }

    // Danh sách số trang
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $page) {
            echo "<span class='current'>$i</span>";
        } else {
            echo "<a href='?page=$i'>$i</a>";
        }
    }

    // Nút Sau
    if ($page < $totalPages) {
        echo "<a href='?page=".($page+1)."'>Sau →</a>";
    }
}
?>
</div>

<br>

<div style="margin-bottom:15px;">
    <a href="index.php">
        <button style="background:#1976d2;">⬅ Quay lại</button>
    </a>
</div>

<?php $conn->close(); ?>

</body>
</html>
