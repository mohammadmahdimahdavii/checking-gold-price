<html>
	<head>
		<title>قیمت لحظه‌ای طلای ۱۸ عیار</title>
		<style>
			body {
				font-family: Tahoma;
				text-align: center;
				margin-top: 120px;
			}

			.card {
				background: #111;
				padding: 50px;
				border-radius: 20px;
				display: inline-block;
			}

			.title {
				font-size: 30px;
				margin-bottom: 20px;
				color:white;
			}

			.price {
				font-size: 45px;
				font-weight: bold;
				color:white;
			}

			.update {
				margin-top: 15px;
				font-size: 16px;
				color: #ccc;
			}
		</style>
	</head>
	<body>

	<div class="card">
		<div class="title">قیمت لحظه‌ای طلای ۱۸ عیار</div>
		<div class="price" id="price">در حال دریافت...</div>
		<div class="update" id="time"></div>
	</div>

	<script>
	async function loadGoldPrice() {
		try {
			const response = await fetch('gold_api.php?api=1');
			const data = await response.json();

			document.getElementById("price").innerText =
				data.price + " " + data.unit;

			document.getElementById("time").innerText =
				"آخرین بروزرسانی: " + data.time;

		} catch (error) {
			document.getElementById("price").innerText = "خطا در دریافت قیمت";
		}
	}

	// بارگذاری اولیه
	loadGoldPrice();

	// بروزرسانی هر 10 ثانیه (Realtime)
	setInterval(loadGoldPrice, 10000);
	</script>

	</body>
</html>