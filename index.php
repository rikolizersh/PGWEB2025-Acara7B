<!DOCTYPE html>
<html>
<head>
    <title>Honkai Impact 3rd Regions</title>
    <style>
        body { font-family: sans-serif; }
        h1 { color: #5e68aa; }
        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }
        thead {
            background-color: #7d5b8b;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        td:first-child {
            font-weight: bold;
            width: 30%;
        }
    </style>
</head>
<body>

    <h1>Honkai Impact 3rd World Map</h1>

    <table>
        <thead>
            <tr>
                <th>Region</th>
                <th>Notable Locations</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // The 2D associative array containing the regions and locations.
            $honkai_regions = array(
                "Far East" => array(
                    "Nagazora City",
                    "St. Freya High School",
                    "Arc City",
                    "SOUKAI City"
                ),
                "Schicksal" => array(
                    "Schicksal HQ (Europe)",
                    "Kolen-s7624",
                    "Coral Island"
                ),
                "Anti-Entropy" => array(
                    "The C-173 Carrier",
                    "Salt Lake Base",
                    "The Deep"
                ),
                "Shenzhou" => array(
                    "Mount Taixuan",
                    "The Mists of Jiuyou",
                    "Fu Hua's Dojo"
                ),
                "Previous Era" => array(
                    "Elysian Realm",
                    "Elysium Everlasting",
                    "The MOTHs Base"
                )
            );

            // Loop through each main region.
            foreach ($honkai_regions as $region => $locations) {
                echo "<tr>";
                // The first cell contains the region name.
                echo "<td>" . str_replace('_', ' ', $region) . "</td>";
                
                // The second cell contains the list of locations.
                // The implode() function joins the array elements with a <br> tag,
                // creating a new line for each location within the cell.
                echo "<td>" . implode("<br>", $locations) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>