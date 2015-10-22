<?php
exit('Please Comeon!');

for ($i=101; $i < 201; $i++) { 
	if (strlen($i) == 1) $i = "00".$i;
	if (strlen($i) == 2) $i = "0". $i;
	$ver = substr($i, 0, 1) . "." . substr($i, 1, 1) . "." . substr($i, 2, 1);

	$myWiki = "
                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___  
    	            _   | |  \___  \ 
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/ 

# Changed in v{$ver}

## Fixed
##### `_().(...)`
....

<br>

## Changed
##### `_().(...)`
....

<br>

## Deprecated
##### `_().(...)`
....

<br>

## New
##### `_().(...)`
....

<br>
";

	file_put_contents('Changed_in_' . $i . '.md', $myWiki);
}