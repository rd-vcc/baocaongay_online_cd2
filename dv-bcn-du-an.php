<div id="dv-bcn-du-an">

	<table>
		<tr>
			<td class="bcn-bold" style="padding: 10px 0px 10px">
								Tên của bạn
			</td>
		</tr>
		<tr>
			<td>
				<select id='select-name'>
					<?php 
						include("dbConfig.php");
						$sql = "SELECT hvt from nhan_vien_cd";
						$result = $conn->query($sql);
						if ($result->num_rows > 0)
						{
							$rows = array();
							while($r = $result->fetch_assoc())
							{
								echo "<option value='". $r["hvt"] ."'>".$r["hvt"]."</option>";
							}
						}
						else
						{
							echo "0 results";
						}
					 ?>
				</select>
			</td>
		</tr>
		<tr>
			<td class="bcn-bold" style="padding: 10px 0px 10px">Ngày</td>
		</tr>
		<tr>
			<td>
				<select id="select-ngay-bcn">
					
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
			<td class="bcn-bold" style="padding: 10px 0px 10px">Bạn làm gì?</td>
		</tr>
		<tr>
			<td>
				<input type="radio" name="rd-cv" id="bc-setup" value="Setup">
				<label for="bc-setup">Setup</label>
			</td>
		</tr>
		<tr>
			<td>
				<input type="radio" name="rd-cv" id="bc-ks" value="Khảo sát">
				<label for="bc-ks">Khảo sát</label>
			</td>
		</tr>
		<tr>
			<td>
				<input type="radio" name="rd-cv" id="bc-dt" value="Tham gia khoá đào tạo">
				<label for="bc-dt">Tham gia khoá đào tạo</label>
			</td>
		</tr>
		<tr>
			<td>
				<input type="radio" name="rd-cv" id="bc-5s" value="5S Dữ liệu">
				<label for="bc-5s">Khác</label>
			</td>
		</tr>
		<tr>
			<td style="padding: 10px 0px 10px">
				<input type="radio" name="rd-prj-for" id="bc-rd1" checked> 
				<label for="bc-rd1" class="bcn-bold" >Thuộc dự án</label>
			</td>
		</tr>
		<tr>
			<td style="padding-left: 30px">
				<select id='select-du-an-cua-ban-bcn' style="width: 300px; ">
					<option value="None">None</option>
					<option value="Khác">Khác</option>
				<?php 
					include('dbConfig.php');
					
					$sql = "SELECT ten_du_an, ma_du_an FROM db_du_an";
					
					$result = $conn->query($sql);
					if ($result->num_rows > 0)
					{
					  
					  
					  while($r = $result->fetch_assoc())
					  {								    
					    echo "<option value='".$r['ma_du_an']."'>".$r['ten_du_an']."</option>";
					  }
					
					}
					
					$conn->close();
				 ?>
				</select>
			</td>
		</tr>
		<tr>
			<td class="bcn-bold" style="padding: 20px 0px 20px">
				THỜI GIAN LÀM
			</td>
		</tr>
		<tr>
			<td class="bcn-bold" style="padding: 10px 0px 10px">From:</td>
		</tr>
		<tr>
			<td>
				<select style="width: 297px; height: 28px" id="select-from-hour-actual" class='select-hour-actual'>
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
						function padStart(string $string, int $length, string $chars = ' '): string
						{
						    return \str_pad($string, $length, $chars, \STR_PAD_LEFT);
						}
					 ?>
				</select>
			</td>
		</tr>
		<tr>
			<td class="bcn-bold" style="padding: 10px 0px 10px">To:</td>
		</tr>
		<tr>
			<td>
				<select style="width: 297px; height: 28px" id="select-to-hour-actual" class='select-hour-actual'>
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
			<td>
				<span class="bcn-bold">Số giờ làm:</span>
				<span id='bcn-totalTime'>0</span>
			</td>
		</tr>
		<tr>
			<td style='text-align: center; padding: 20px 0px 0px 110px'>
				<button id="btnSaveBcn" class="myButton2" style="width: 200px; display: block;">
					<img src="images/save.png" style="width: 20px; height: 20px">&nbsp; Add
				</button>
			</td>
		</tr>
	
	</div>