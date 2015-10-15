
                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___  
    	            _   | |  \___  \ 
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/ 

# Changed in v0.0.5

## Fixed
- See `_().require(...)`@Changed

## Changed
##### `_().require(...)`
does not load script 2 times anymore, it uses now straight away the callback, if loaded before

## Deprecated
- none

## New
##### `_().format('hi %s', 'wesley');` 

basic sprintf (supports only %s, %d)

<br>

##### `_().merge(obj1, obj2);`

Merge 2 objects