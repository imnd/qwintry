<style>
html,body {
	margin:0;
	padding:0;
}
#feedback { 
  height: 104px; 
  width: 104px; 
  position: fixed; 
  top: 40%; 
  z-index: 999;
  /*transform: rotate(-90deg);
  -webkit-transform: rotate(-90deg); 
  -moz-transform: rotate(-90deg); 
  -o-transform: rotate(-90deg); 
  filter: progid:DXImageTransform.Microsoft.BasicImage(rotation=3);*/
}

#feedback input { 
  display: block; 
  background: #090; 
  height: 35px; 
  width: 220px; 
  padding: 8px 16px;
  color: #fff; 
  font-family: Arial, sans-serif; 
  font-size: 20px; 
  font-weight: bold; 
  text-decoration: none; 
  border-bottom: solid 1px #333;
  border-left: solid 1px #333;
  border-right: solid 1px #fff;
  border:0;
}

#feedback a:hover { 
  background: #06c; 
}
</style>


	<table><tr><td valign=top>
	<h1>Take a photo (press Enter to capture)</h1>
	<script type="text/javascript" src="/camera/webcam.js"></script>
	
	
	<script language="JavaScript">
		webcam.set_api_url( '/site/take-picture' );
		webcam.set_quality( 90 ); // JPEG quality (1 - 100)
		webcam.set_shutter_sound( true, '/camera/shutter.mp3' ); // play shutter click sound
	</script>
	
	<div class="webcam-container" onClick="take_snapshot()">
	<script language="JavaScript">
		document.write( webcam.get_html(600, 450) );
	</script>
	</div>
	
	<!-- Some buttons for controlling things -->
	<br/><form>
		<input type=button value="Configure..." onClick="webcam.configure()">
		&nbsp;&nbsp;
		<div id="feedback">
		<input type=button value="Take Snapshot" onClick="take_snapshot()">
		</div>

	</form>
	

	<script language="JavaScript">
		webcam.set_hook( 'onComplete', 'my_completion_handler' );

		document.onkeydown = function(e) {
		    e = e || window.event;
		    if (e.keyCode == 13) {
		        take_snapshot();
		    }
		};
		
		function take_snapshot() {
			// take snapshot and upload to server
			document.getElementById('upload_results').innerHTML = '<h1>Uploading...</h1>';
			webcam.snap();
		}
		
		function my_completion_handler(msg) {
			// extract URL out of PHP output
			if (msg.match(/http\:\/\/\S+/)) {
				var image_url = msg;
				msg.match(/(\d+)/);
				

				// show JPEG image in page
				document.getElementById('upload_results').innerHTML = 
					'<h1>Upload Successful!</h1>' + 
					'<div>JPEG URL: ' + image_url + '</div>' +
					'<div>IMAGE ID: <input id="image-id" size="30" autofocus="autofocus" type="text" value="' + RegExp.$1 + '" /></div>' + 
					'<img src="' + image_url + '">';
				document.getElementById('image-id').select();
				// reset camera for another shot
				webcam.reset();
			}
			else alert("PHP Error: " + msg);
		}
	</script>
	
	</td><td width=50>&nbsp;</td><td valign=top>
		<div id="upload_results" style="background-color:#eee;"></div>
	</td></tr></table>