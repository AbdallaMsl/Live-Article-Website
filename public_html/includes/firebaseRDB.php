<?php
class firebaseRDB {
    private $databaseURL;

    function __construct($databaseURL) {
        $this->databaseURL = rtrim($databaseURL, '/');
    }

    private function request($path, $method = 'GET', $data = null) {
        $url = $this->databaseURL . $path . ".json";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        $response = curl_exec($ch);
        curl_close($ch);
        return $response;
    }

    function insert($path, $data) {
        return $this->request("/" . trim($path, '/'), 'POST', $data);
    }

    function retrieve($path) {
        return $this->request("/" . trim($path, '/'));
    }

    function update($path, $key, $data) {
        return $this->request("/" . trim($path, '/') . "/" . $key, 'PATCH', $data);
    }

    function delete($path, $key) {
        return $this->request("/" . trim($path, '/') . "/" . $key, 'DELETE');
    }
}
?>
