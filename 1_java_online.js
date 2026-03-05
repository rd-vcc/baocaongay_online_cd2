

function xoaRowBcnActualDuAn(btn)
  {
    var tr = btn.parentElement.parentElement;
    tr.style.display = "none";
    var id = btn.id.split("-")[2];
    var arr = {};
    arr["req"] = "DELETE_GIO_LAM_ACTUAL_DU_AN";
    arr["id"] = id;
    var jsonArr = JSON.stringify(arr);
    $.ajax({
      url : "server.php",
      type : "post",
      dataType:"text",
      data : {
        dataGet: jsonArr
      },
    success : function (result){
      console.log(result);
      }
    })
  }
  

  // Hàm chuyển đổi hh:mm sang giây
  function timeToSeconds(timeStr) {
    if (!timeStr) return 0;
    
    timeStr = timeStr.trim();
    const timeRegex = /^([0-1]?[0-9]|2[0-3]):([0-5][0-9])$/;
    if (!timeRegex.test(timeStr)) {
      return 0;
    }
    
    const parts = timeStr.split(':');
    const hours = parseInt(parts[0], 10);
    const minutes = parseInt(parts[1], 10);
    
    return hours * 3600 + minutes * 60;
  }


  function calculateTotalTimeFromSeconds(fromSeconds, toSeconds) {
    let fromMinutes = Math.floor(fromSeconds / 60);
    let toMinutes = Math.floor(toSeconds / 60);
    
    let totalHours = Math.floor(toMinutes / 60) - Math.floor(fromMinutes / 60);
    let totalMinutes = (toMinutes % 60) - (fromMinutes % 60);
    
    if (totalMinutes < 0) {
      totalHours -= 1;
      totalMinutes += 60;
    }
    
    // Xử lý qua ngày 
    if (totalHours < 0) {
      totalHours += 24;
    }
    
  
    let lunchStartInMinutes = 12 * 60;
    let lunchEndInMinutes = 13 * 60;   
    
    // Tính toán thời gian giao nhau 
    let overlapStart = Math.max(fromMinutes, lunchStartInMinutes);
    let overlapEnd = Math.min(toMinutes, lunchEndInMinutes);
    
    // Nếu có giao nhau (ít nhất 1 phút) thì có nghỉ trưa 
    let hasLunchBreak = (overlapStart < overlapEnd);
    
    // Nếu có giờ nghỉ trưa, trừ đi 1 giờ 
    if (hasLunchBreak) {
      totalHours -= 1;
    }
    
    // Đảm bảo không có giá trị âm 
    if (totalHours < 0) {
      totalHours = 0;
      totalMinutes = 0;
    } else if (totalHours === 0 && totalMinutes < 0) {
      totalMinutes = 0;
    }
    
    return totalHours + " giờ " + totalMinutes + " phút";
  }

/* NỘP BÁO CÁO */
$('#btnSaveBcn').on('click', function () {

  let projectId = $('#id_du_an_cd').val();
  let projectName = $('#tenDuAn').val().trim();

  let reporterId = $('#id_nhan_vien_cd').val();
  let reporterName = $('#tenNhanVien').val().trim();

  let reportDate = $('#select-ngay-bcn').val();
  let timeFrom = $('#select-from-hour-actual').val();
  let timeTo = $('#select-to-hour-actual').val();
  let totalTime = $('#bcn-totalTime').val();

  let selectedWork = $('input[name="rd-cv"]:checked').val() || '';
  let worksArray = [];
  let othersDetails = '';
  $('input[name="rd-cv"]:checked').each(function(){
    worksArray.push($(this).val());
  });
  /* VALIDATE */

if (!reporterId || reporterId == 0) {
  alert('Vui lòng chọn đúng nhân viên từ danh sách!');
  $('#tenNhanVien').focus();
  return;
}

if (worksArray.length === 0) {
  alert('Vui lòng chọn ít nhất một công việc!');
  return;
}

/* Xử lý Others */
if (worksArray.includes('Others')) {
  othersDetails = $('#cong_viec_khac').val().trim();
  if (!othersDetails) {
    alert('Vui lòng nhập công việc khác!');
    $('#cong_viec_khac').focus();
    return;
  }
}


  let dataSend = {
    req: 'SAVE_BAO_CAO_NGAY',
    project_id: projectId,
    project_name: projectName,
    report_date: reportDate,
    time_from: timeFrom,
    time_to: timeTo,
    total_time: totalTime,
    works: worksArray,
    others_details: othersDetails,
    survey_details: '',
    reporter_name: reporterName
  };

  $.post('server.php', {
    dataGet: JSON.stringify(dataSend)
  }, function (res) {

    let result = JSON.parse(res);

    if (result.status === 'success') {
      alert('Lưu báo cáo thành công!');
      window.location.href = 'bang_ket_qua.php';
    } else {
      alert('Lỗi: ' + result.message);
      console.log(result);
    }

  });

});

  $("#select-ngay-bcn").change(function(e){
        loadTableBcnDuAnActual();
  });
  
  
  // Hàm format giây thành hh:mm
  function formatSecondsToTime(seconds) {
    seconds = parseInt(seconds);
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    
    return padStart(hours.toString()) + ':' + padStart(minutes.toString());
  }
  
  function padStart(string, length = 2, char = '0') {
    string = string.toString();
    while (string.length < length) {
      string = char + string;
    }
    return string;
  }