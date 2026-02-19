<?php

	function getGold18Price() {
		$url = "https://www.tgju.org/profile/geram18";

		// تنظیمات برای جلوگیری از بلاک شدن
		$options = [
			"http" => [
				"method" => "GET",
				"header" => "User-Agent: Mozilla/5.0\r\n"
			]
		];

		$context = stream_context_create($options);
		$html = file_get_contents($url, false, $context);

		if (!$html) {
			return "خطا در دریافت داده";
		}

		// استخراج قیمت با Regex (پایدارتر برای tgju)
		if (preg_match('/data-col="info.last_trade.PDrCotVal">(.*?)</', $html, $matches)) {
			return trim($matches[1]);
		} else {
			return "قیمت یافت نشد";
		}
	}

	// اگر API صدا زده شد
	if (isset($_GET['api'])) {
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode([
			"name" => "طلای ۱۸ عیار",
			"price" => getGold18Price(),
			"unit" => "تومان",
			"time" => date("H:i:s")
		], JSON_UNESCAPED_UNICODE);
		exit;
	}
?>