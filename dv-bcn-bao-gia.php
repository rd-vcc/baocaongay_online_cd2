<div id="dv-bcn-bao-gia" style="display: none">
	
	<table style="margin-left: 20px; width: 95%">
		<tr>
			<td class="bcn-bold" colspan="2">
				Ngày
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<select id="select-ngay-bcn-bao-gia">
					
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
				<table style="width: 80%">
					<tr>
						<td class="bcn-bold">
							<input type="radio" name="rd-prj-bcn-bao-gia" id='cb-new-prj-bcn-bao-gia' checked>
							<label for="cb-new-prj-bcn-bao-gia"  class="bcn-bold">Dự án mới</label>
						</td>
					</tr>
					<tr>
						<td class="pad-left-40">
							<input type="text" name="" id="new-prj-bcn-bao-gia" style="width: 95%">
						</td>
					</tr>
					<tr>
						<td>
							<input type="radio" name="rd-prj-bcn-bao-gia"  id='cb-old-prj-bcn-bao-gia' checked>
							<label for="cb-old-prj-bcn-bao-gia" class="bcn-bold">Dự án đã lưu</label>
						</td>
					</tr>
					<tr>
						<td class="bcn-bold pad-left-40" >
							<select id="old-prj-bcn-bao-gia" style="margin-left: 0px; width: 95%">
								<option value=""></option>
								<?php 
									include('dbConfig.php');
									
									$sql = "SELECT ten_du_an FROM vcc_manager.db_gio_lam_cd WHERE ten_du_an <> '' GROUP BY ten_du_an ORDER BY id DESC";
									
									$result = $conn->query($sql);
									if ($result->num_rows > 0)
									{
									  while($r = $result->fetch_assoc())
									  {								    
									    echo "<option value='".$r['ten_du_an']."'>".$r['ten_du_an']."</option>";
									  }
									
									}
									
									$conn->close();

								 ?>
							</select>
						</td>
					</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-bao-gia" id="bc-bg" value="Lập list LKTC" checked>
				<label for="bc-bg" >Lập list LKTC</label>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-bao-gia" id="bc-bc" value="Làm báo cáo" checked>
				<label for="bc-bc" >Làm Báo cáo</label>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-bao-gia" id="bc-ks" value="Khảo sát" checked>
				<label for="bc-ks" >Khảo sát</label>
			</td>
		</tr>
		<tr>
			<td class="pad-left-40" colspan="2">
				<input type="radio" name="rd-cv-bao-gia" id="bc-ks" value="DR nội bộ" checked>
				<label for="bc-dr" >DR Nội bộ</label>
			</td>
		</tr>
		<tr>
			<td class="bcn-bold" colspan="2">From</td>
		</tr>
		<tr>
			<td style="padding-left: 40px" colspan="2">
				<select style="width: 297px; height: 28px" id="select-from-hour-actual-bao-gia" class='select-hour-actual-bao-gia'>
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
				<select style="width: 297px; height: 28px" id="select-to-hour-actual-bao-gia" class='select-hour-actual-bao-gia'>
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
				<span id='totalTime-bcn-bao-gia'>0</span>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<button id="btnSaveBaoGiaBcn" class="myButton2" style="width: 200px; display: block;">
					<img src="images/save.png" style="width: 20px; height: 20px">&nbsp; Add
				</button>
			</td>
		</tr>
		<tr>
			<td colspan="2">
				<div style="overflow: scroll; width: 100%">
					<table class='table' id='tbl-bcn-actual-bao-gia'>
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