<?php 
    
    function getFile($directoryName):array{
        // scan directory
        $csv_array_list = []; 
        $contentOfDirectory = scandir($directoryName);
        
        // filter csv files
        $csvFileInDirectory = array_filter($contentOfDirectory,function($element){
            return str_contains($element,".csv");
        });

        // iterate over all csv file and push it to array
       foreach($csvFileInDirectory as $csvFile){
        $getStream = fopen("../transaction_file/".$csvFile,"r") or die("file not found");
            while(! feof($getStream))
            {
                array_push($csv_array_list,fgetcsv($getStream));
            }
          fclose($getStream);

          // return csv array
          return $csv_array_list;
       }
    }

    return getFile("../transaction_file");
?>