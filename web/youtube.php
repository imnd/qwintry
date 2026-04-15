<?php
ini_set('display_errors', 1);

$channel_id = 'UC4YINqds1gXgj26lw48FINw';

define('VIDEOS_NUM', 10);
define('VIDEO_IGNORE_PERIOD', 60 * 60 * 24 * 14);

function get_yt_subs($username)
{

    $xmlData = file_get_contents('http://gdata.youtube.com/feeds/api/users/' . $username);
    $xmlData = str_replace('yt:', 'yt', $xmlData);

    $xml = new SimpleXMLElement($xmlData);

    $subs = (int)$xml->ytstatistics['subscriberCount'];

    return $subs;
}

function get_yt_views($username)
{
    $xml = simplexml_load_string(file_get_contents('http://gdata.youtube.com/feeds/api/videos?orderby=published&author=' . $username));
    $now = time();

    $cc = 0;
    $totalViewCount = 0;

    $items = [];

    foreach ($xml->entry as $item) {
        $time = strtotime($item->published);


        if (($now - $time) < VIDEO_IGNORE_PERIOD) {
            continue;
        }

        $cc++;
        if ($cc > VIDEOS_NUM) break;

        $stat = (int)$item->xpath('yt:statistics')[0]->attributes()['viewCount'];
        $totalViewCount += $stat;
        $items[] = ['viewCount' => $stat, 'title' => $item->title . ''];
        //var_dump($item->xpath('yt:statistics')[0]->attributes()['viewCount']);
    }

    return ['totalViewCount' => $totalViewCount, 'items' => $items];
}
?>

    <form method="get">
        <label style="width:100px; display:inline-block">ID канала</label> <input style="width:200px" type="text" name="channel_id" value="<?= isset($_REQUEST['channel_id']) ? $_REQUEST['channel_id'] : '' ?>"> <br />

        <label style="width:100px; display:inline-block">Бюджет</label> <input style="width:200px" type="text" name="price" value="<?= isset($_REQUEST['price']) ? $_REQUEST['price'] : '' ?>"> руб <br />
        <input type="submit" value="Посчитать"/>
    </form>

<?php
if (!empty($_REQUEST['channel_id'])) {
    $views = get_yt_views($_REQUEST['channel_id']);
    $subs = get_yt_subs($_REQUEST['channel_id']);

    $p = ($subs + $views['totalViewCount']);
    echo 'Индекс канала: <h3>' . round($p / 100) . '</h3>';
    echo 'Подписчиков:<h3>' . $subs . '</h3>';
    echo 'Просмотров <small>(последние 10 видео, залитые не менее чем 2 недели назад)</small>:<h3>' . $views['totalViewCount'] . '</h3>';

    if (!empty($_REQUEST['price'])) {
        echo 'Коэффициент по бюджету:<h3>' . round($p / $_REQUEST['price'], 2) . '</h3>';
    }

} 

