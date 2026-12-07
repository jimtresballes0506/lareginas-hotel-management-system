<?php
require_once "db/db.php";
require_once "db/config.php";
require_once __DIR__ . "/process/auth.php";
require_admin_json();


if(isset($_GET['query'])) {
    // Escape LIKE wildcards so the search text is matched literally.
    $prefix = addcslashes($_GET['query'], '%_\\') . '%';
    $records = $crud->read("SELECT * FROM tbl_booking WHERE `name` LIKE ? ORDER BY `name` ASC LIMIT 50", [$prefix]);

    $results = "";

    if ($records !== false) {
        foreach($records as $record) {
            $record = array_map('e', $record);
            $results .= '<tr>
                            <td style="text-align:left;">'.$record['booking_id'].'</td>
                            <td style="text-align:left;">'.$record['name'].'</td>
                            <td style="text-align:left;">'.$record['address'].'</td>
                            <td style="text-align:left;">'.$record['cp'].'</td>
                            <td style="text-align:left;">'.$record['guest_count'].'</td>
                            <td style="text-align:left;">'.$record['c_in_date'].'</td>
                            <td style="text-align:left;">'.$record['c_out_date'].'</td>
                            <td style="text-align:left;">'.($record['amenities'] ?? '').'</td>
                            <td style="text-align:left;">'.($record['foods'] ?? '').'</td>
                            <td style="text-align:left;">'.($record['items'] ?? '').'</td>
                            <td style="text-align:left;">'.$record['category'].'</td>
                        </tr>';
        }
    }
    echo $results;
}
?>
