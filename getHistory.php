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
  <th>Released</th>
 </tr>
";

for ($i=1; $i < 101; $i++) 
{ 
	if($i<10)      $makeVersion = "00" . $i;
	elseif($i<100) $makeVersion = "0"  . $i;
	else           $makeVersion =        $i;
	$otherVersion = $makeVersion;
    $makeVersion  = substr($makeVersion, 0, 1) . "." . substr($makeVersion, 1, 1) . "." . substr($makeVersion, 2, 1);

    if (file_exists("../" . $otherVersion) Or file_exists("../_.js.archive/" . $otherVersion))
    {
    $released = (file_exists("../" . $otherVersion) ? '☑️' : '❌');
    // echo "Released {$makeVersion} = {$released}" . PHP_EOL;

    $toMD .= "<tr>
    <td>{$makeVersion}</td>
    <td><a href='https://github.com/wesdegroot/_.js/issues?q=Discuss+v{$makeVersion}' target='_blank'>Discussion</a></td>
    <td><a href='https://github.com/wesdegroot/_.js/wiki/Changed_in_{$otherVersion}' target='_blank'>Wiki</a></td>
    <td><a href='https://github.com/wesdegroot/_.js/wiki/Function_List_{$otherVersion}' target='_blank'>Function list</a></td>
    <td>{$released}</td>
    </tr>";
	}
}

$toMD .= PHP_EOL."</table>".PHP_EOL;

file_put_contents("History.md", $toMD);