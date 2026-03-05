<div id="dv-bcn-khac" style="display: none">
	<table style="margin-left: 20px; width: 95%">
		<tr>
			<td class="bcn-bold" colspan="2">
				Ngày
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<select id="select-ngay-bcn-khac">
					
					<?php 
						echo "<option value='".date('d-m-Y')."'>Hôm nay</option>";
						for($i=1; $i < 20; $i++)
						{
							$txt = date('d-m-Y', strtotime((0-$i).' day', strtotime(date('Y-m-d'))));
							echo "<option value='$txt'>$txt</option>";
						}
					 ?>
					
				</select>
			</td>
		</tr>
		<tr>
			<td class="bcn-bold" style="width: 400px">Bạn làm gì</td>
			<td rowspan="5" class="pad-left-40">
				<table>
					<tr>
						<td class="bcn-bold" colspan="2">From</td>
					</tr>
					<tr>
						<td style="padding-left: 40px" colspan="2">
							<select style="width: 297px; height: 28px" id="select-from-hour-actual-khac" class='select-hour-actual-khac'>
								<?php
									$h = 7; 
									for($i = 0; $i < 32; $i++)
									{
										$m = 30 * ($i %2);
										if($i % 2 == 0) $h++;
										$txt = padStart($h, 2,'0') . ":" . padStart($m, 2,'0');
										$val = padStart($h, 2,'0') * 3600 + padStart($m, 2,'0') * 60;
										echo "<option value='$val'>$txt</option>";
									}
									
								 ?>
							</select>
						</td>
					</tr>
					<tr>
						<td class="bcn-bold" colspan="2">To</td>
					</tr>
					<tr>
						<td style="padding-left: 40px" colspan="2">
							<select style="width: 297px; height: 28px" id="select-to-hour-actual-khac" class='select-hour-actual-khac'>
								<?php
									$h = 7; 
									for($i = 0; $i < 32; $i++)
									{
										$m = 30 * ($i %2);
										if($i % 2 == 0) $h++;
										$txt = padStart($h, 2,'0') . ":" . padStart($m, 2,'0');
										$val = padStart($h, 2,'0') * 3600 + padStart($m, 2,'0') * 60;
										echo "<option value='$val'>$txt</option>";
									}
									
								 ?>
							</select>
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<span class="bcn-bold" colspan="2">Số giờ làm:</span>
							<span id='totalTime-bcn-khac'>0</span>
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<button id="btnSaveKhacBcn" class="myButton2" style="width: 200px; display: block;">
								<img src="images/save.png" style="width: 20px; height: 20px">&nbsp; Add
							</button>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-khac" id="bc-khac-1" value="Tham gia khoá đào tạo" checked>
				<label for="bc-khac-1" >Tham gia khoá đào tạo</label>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-khac" id="bc-khac-2" value="Đào tạo nhân viên khác" checked>
				<label for="bc-khac-2" >Đào tạo nhân viên khác</label>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-khac" id="bc-khac-3" value="Làm tài liệu nội bộ" checked>
				<label for="bc-khac-3" >Làm tài liệu nội bộ</label>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-khac" id="bc-khac-4" value="Khác" checked>
				<label for="bc-khac-4" >Khác:</label>
				<br>
				<input type="text" name="" id='bc-khac-5' placeholder="nhap noi dung" style="margin-left: 30px; padding: 10px; border-radius: 3px">
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-khac" id="bc-khac-6" value="Nghỉ" >
				<label for="bc-khac-6">Nghỉ</label>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div style="overflow: scroll; width: 100%">
					<table class='table' id='tbl-bcn-actual-khac'>
						<tr>
							<th>Dự án</th>
							<th>Hạng mục</th>
							<th>From</th>
							<th>To</th>
							<th>Xoá</th>
						</tr>
					</table>
				</div>
			</td>
		</tr>
	</table>
</div>