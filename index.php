<?php
include("dbConfig.php");

/* ======================
   LẤY DANH SÁCH NHÂN VIÊN
====================== */
$nhanVien = [];
$sqlNV = "SELECT hvt FROM nhan_vien_cd";
$rsNV = $conn->query($sqlNV);
if ($rsNV && $rsNV->num_rows > 0) {
    while ($r = $rsNV->fetch_assoc()) {
        $nhanVien[] = $r["hvt"];
    }
}
function tinhTongThoiGianReact($from, $to) {
    if (empty($from) || empty($to)) {
        return "0 giờ 0 phút";
    }
    
    // Parse thời gian
    list($fromHours, $fromMinutes) = explode(':', $from);
    list($toHours, $toMinutes) = explode(':', $to);
    
    $fromHours = intval($fromHours);
    $fromMinutes = intval($fromMinutes);
    $toHours = intval($toHours);
    $toMinutes = intval($toMinutes);
    $totalHours = $toHours - $fromHours;
    $totalMinutes = $toMinutes - $fromMinutes;
  
    if ($totalMinutes < 0) {
        $totalHours -= 1;
        $totalMinutes += 60;
    }
    if ($totalHours < 0) {
        $totalHours += 24;
    }
 
    $fromInMinutes = $fromHours * 60 + $fromMinutes;
    $toInMinutes = $toHours * 60 + $toMinutes;
    $lunchStartInMinutes = 12 * 60;
    $lunchEndInMinutes = 13 * 60;  
    $overlapStart = max($fromInMinutes, $lunchStartInMinutes);
    $overlapEnd = min($toInMinutes, $lunchEndInMinutes);
    
    $hasLunchBreak = ($overlapStart < $overlapEnd);
    
    if ($hasLunchBreak) {
        $totalHours -= 1;
    }
    
    if ($totalHours < 0) {
        $totalHours = 0;
        $totalMinutes = 0;
    } else if ($totalHours === 0 && $totalMinutes < 0) {
        $totalMinutes = 0;
    }
    
    return $totalHours . " giờ " . $totalMinutes . " phút";
}

// Tính toán tổng thời gian ban đầu
$timeFrom = '08:00';
$timeTo = '17:00';
$totalTimeInitial = tinhTongThoiGianReact($timeFrom, $timeTo);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title>Báo cáo ngày CD2</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="baocaongay.css?=v3">
<script src="jquery-3.4.1.js"></script>
<script src="select2.min.js"></script>
</head>

<body>

<div id="dv-bcn-du-an">
  <div class="bcn-title">BÁO CÁO NGÀY CD2</div>

  <div class="bcn-layout">

    <!-- CỘT TRÁI -->
    <div>

    <div class="bcn-card card-grow">
      <h3>Nhân viên</h3>
      <div style="position:relative">
        <input type="text" id="tenNhanVien" placeholder="Nhập tên nhân viên..." autocomplete="off">
        <input type="hidden" id="id_nhan_vien_cd">
        <div id="suggestBoxNV"></div>
      </div>
    </div>

      <div class="bcn-card card-grow">
        <h3>Ngày báo cáo</h3>
        <select id="select-ngay-bcn">
          <option value="<?= date('d-m-Y') ?>">Hôm nay</option>
          <?php for($i=1;$i<=20;$i++): $d=date('d-m-Y',strtotime("-$i day")); ?>
          <option value="<?= $d ?>"><?= $d ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="bcn-card card-grow"> 
        <h3>Thời gian làm việc</h3> 
        <div class="time-row-modern"> 
          <div class="time-col"> 
            <label>Thời gian từ </label> 
            <input type="time" id="select-from-hour-actual" value="08:00">
          </div> 
          <div class="time-col"> 
            <label>Thời gian đến </label> 
            <input type="time" id="select-to-hour-actual" value="17:00">
          </div>

          <div class="time-col time-total"> 
            <label>Tổng thời gian (đã trừ nghỉ trưa 1 giờ 12:00-13:00)</label> 
            <input type="text" id="bcn-totalTime" value="<?= $totalTimeInitial ?>" readonly> 
          </div> 
        </div>
      </div>

      <div class="bcn-card">
        <h3>Dự án</h3>
        <div style="position:relative">
          <input type="text" id="tenDuAn" placeholder="Nhập tên dự án..." autocomplete="off">
          <input type="hidden" id="id_du_an_cd">
          <div id="suggestBox"></div>
        </div>
      </div>

    </div>

    <!-- CỘT PHẢI -->
    <div>

      <div class="bcn-card">
        <h3>Công việc thực hiện</h3>

        <?php
         $congViec = [
          "Flowchart",
          "CHECKSHEET",
          "PLC",
          "HDSD",
          "HMI",
          "Delivery",
          "Robot",
          "Setup",
          "DR",
          "TEST",
          "Others"
        ];
        foreach ($congViec as $cv):
          $id = md5($cv);
        ?>
          <div class="radio-item">
          <label class="radio-line" for="<?= $id ?>">
          <input type="checkbox" name="rd-cv" id="<?= $id ?>" value="<?= htmlspecialchars($cv) ?>">

            <span><?= htmlspecialchars($cv) ?></span>
          </label>
          </div>
        <?php endforeach; ?>

        <input id="cong_viec_khac" placeholder="Nhập công việc khác">
        </div>


      <div class="bcn-card">
      <button type="button" id="btnSaveBcn">Nộp báo cáo</button>
        <a href="bang_ket_qua.php" class="btn-xem-ket-qua">Xem báo cáo</a>
      </div>

    </div>

  </div>
</div>
<script src="1_java_online.js?v=4"></script>
<script>
  /* search nhân viên */
$('#tenNhanVien').on('keyup', function () {
  let keyword = $(this).val().trim();
  if (keyword.length < 1) {
    $('#suggestBoxNV').hide();
    return;
  }

  $.post('server.php', {
    dataGet: JSON.stringify({
      req: 'SEARCH_NHAN_VIEN',
      keyword: keyword
    })
  }, function (res) {
    let data = JSON.parse(res);
    let html = '';

    if (data.length === 0) {
      html = '<div class="suggest-item">Không có nhân viên</div>';
    } else {
      data.forEach(i => {
        html += `
          <div class="suggest-item"
               data-id="${i.id}"
               data-text="${i.text}">
            ${i.text}
          </div>`;
      });
    }

    $('#suggestBoxNV').html(html).show();
  });
});

$(document).on('click', '#suggestBoxNV .suggest-item', function () {
  $('#tenNhanVien')
    .val($(this).data('text'))
    .prop('readonly', true)
    .addClass('input-locked');

  $('#id_nhan_vien_cd').val($(this).data('id'));
  $('#suggestBoxNV').hide();
});

/* Click vào để sửa lại */
$('#tenNhanVien').on('click', function(){
  if ($(this).prop('readonly')) {
    $(this)
      .prop('readonly', false)
      .val('')
      .removeClass('input-locked');
    $('#id_nhan_vien_cd').val('');
  }
});

/* search dự án */
$('#tenDuAn').on('keyup',function(){
  let keyword=$(this).val().trim();
  if(keyword.length<1){$('#suggestBox').hide();return;}
  $.post('server.php',{
    dataGet:JSON.stringify({req:'SEARCH_DU_AN',keyword})
  },function(res){
    let data=JSON.parse(res),html='';
    if(data.length===0) html='<div class="suggest-item">Không có dự án</div>';
    else data.forEach(i=>{
      html+=`<div class="suggest-item" data-id="${i.id}" data-text="${i.text}">${i.text}</div>`;
    });
    $('#suggestBox').html(html).show();
  });
});

$(document).on('click', '#suggestBox .suggest-item', function () {
  $('#tenDuAn')
    .val($(this).data('text'))
    .prop('readonly', true)
    .addClass('input-locked');

  $('#id_du_an_cd').val($(this).data('id'));
  $('#suggestBox').hide();
});

/* Click để sửa */
$('#tenDuAn').on('click', function(){
  if ($(this).prop('readonly')) {
    $(this)
      .prop('readonly', false)
      .val('')
      .removeClass('input-locked');
    $('#id_du_an_cd').val('');
  }
});


/* bật / tắt công việc khác */
$('input[name="rd-cv"]').on('change', function(){
  if ($('input[name="rd-cv"][value="Others"]').is(':checked')) {
    $('#cong_viec_khac').prop('disabled', false);
  } else {
    $('#cong_viec_khac').prop('disabled', true).val('');
  }
}).trigger('change');


// Hàm tính tổng giờ 
function tinhTongGio() {
  let fromStr = $('#select-from-hour-actual').val() || '00:00';
  let toStr = $('#select-to-hour-actual').val() || '00:00';
  
  // Parse thời gian
  let fromParts = fromStr.split(':');
  let toParts = toStr.split(':');
  
  let fromHours = parseInt(fromParts[0]) || 0;
  let fromMinutes = parseInt(fromParts[1]) || 0;
  let toHours = parseInt(toParts[0]) || 0;
  let toMinutes = parseInt(toParts[1]) || 0;
  
  // Tính chênh lệch cơ bản 
  let totalHours = toHours - fromHours;
  let totalMinutes = toMinutes - fromMinutes;
  
  // Xử lý phút âm 
  if (totalMinutes < 0) {
    totalHours -= 1;
    totalMinutes += 60;
  }
  
  // Xử lý qua ngày 
  if (totalHours < 0) {
    totalHours += 24;
  }

  let fromInMinutes = fromHours * 60 + fromMinutes;
  let toInMinutes = toHours * 60 + toMinutes;
  let lunchStartInMinutes = 12 * 60; 
  let lunchEndInMinutes = 13 * 60; 
  

  let overlapStart = Math.max(fromInMinutes, lunchStartInMinutes);
  let overlapEnd = Math.min(toInMinutes, lunchEndInMinutes);
  

  let hasLunchBreak = (overlapStart < overlapEnd);
  

  if (hasLunchBreak) {
    totalHours -= 1;
  }
  

  if (totalHours < 0) {
    totalHours = 0;
    totalMinutes = 0;
  } else if (totalHours === 0 && totalMinutes < 0) {
    totalMinutes = 0;
  }
  
  $('#bcn-totalTime').val(totalHours + ' giờ ' + totalMinutes + ' phút');
}
$('#select-from-hour-actual, #select-to-hour-actual')
  .on('change input blur', function () {
    tinhTongGio();
  });
$(function () {
  tinhTongGio();
});
window.addEventListener('load', function () {
  window.scrollTo(0, 0);
});
$('input[name="rd-cv"]').on('change', function(){
  if ($('input[name="rd-cv"][value="Others"]').is(':checked')) {
    $('#cong_viec_khac').prop('disabled', false);

    // Disable dự án
    $('#tenDuAn').val('').prop('readonly', true);
    $('#id_du_an_cd').val('');
  } else {
    $('#cong_viec_khac').prop('disabled', true).val('');
    $('#tenDuAn').prop('readonly', false);
  }
});
</script>

</body>
</html>