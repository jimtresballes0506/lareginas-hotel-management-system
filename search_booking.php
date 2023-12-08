<?php
require_once "db/db.php";
require_once "db/config.php";


if(isset($_GET['query'])) {
    $query = $_GET['query'];

    $sql = "SELECT * FROM tbl_booking WHERE `name` LIKE '$query%' ORDER by `name` ASC LIMIT 50";
    $records = $crud->read($sql);

    $results = "";

    if ($records !== false) {
        foreach($records as $record) {
            $results .= '<tr>
                            <td style="text-align:left;">'.$record['booking_id'].'</td>
                            <td style="text-align:left;">'.$record['name'].'</td>
                            <td style="text-align:left;">'.$record['address'].'</td>
                            <td style="text-align:left;">'.$record['cp'].'</td>
                            <td style="text-align:left;">'.$record['guest_count'].'</td>
                            <td style="text-align:left;">'.$record['c_in_date'].'</td>
                            <td style="text-align:left;">'.$record['c_out_date'].'</td>
                            <td style="text-align:left;">'.$record['amenities'].'</td>
                            <td style="text-align:left;">'.$record['foods'].'</td>
                            <td style="text-align:left;">'.$record['items'].'</td>
                            <td style="text-align:left;">'.$record['category'].'</td>
                            <td>
                            <button type="button" class="btn btn-primary m-b-10 m-l-5">Modify</button>
                            <button type="button" class="btn btn-danger m-b-10 m-l-5">Delete</button>
                            </td>
                        </tr>';
        }
    }
    echo $results;
}
?>
