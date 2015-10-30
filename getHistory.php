<?php
$toMD = "
                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___  
    	            _   | |  \\___  \\ 
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \\____/  |______/ 

# History

What's Changed in this version?

When is it Released...

<br>

<table>
 <tr>
  <th>Version</th>
  <th>Discussion</th>
  <th>Wiki (Changed)</th>
  <th>Function list</th>
 </tr>
";

for ($i=0; $i < 101; $i++) 
{ 
	if($i<10)      $makeVersion = "00" . $i;
	elseif($i<100) $makeVersion = "0"  . $i;
	else           $makeVersion =        $i;
    $makeVersion = substr($makeVersion, 0, 1) . "." . substr($makeVersion, 1, 1) . "." . substr($makeVersion, 2, 1);

    echo $makeVersion . PHP_EOL;
}