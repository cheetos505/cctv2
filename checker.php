if($status == "offline"){
    $token = "ใส่_LINE_TOKEN";
    $msg = "🚨 กล้องล่ม: $url";

    file_get_contents("https://notify-api.line.me/api/notify?message=".urlencode($msg), false,
        stream_context_create([
            "http" => [
                "method" => "POST",
                "header" => "Authorization: Bearer $token"
            ]
        ])
    );
}
