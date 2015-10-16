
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

<br>

##### `_().toArray(...);`
Now supports `_().toArray({my:'object',to:'array');`

<br>

## Deprecated
##### `_().multimedia Config parameter 'visible'`
Not really needed anymore (now via auto-detecting multimedia type)

## New
##### `_().format('hi %s', 'wesley');` 

basic sprintf (supports only %s, %d)

<br>

##### `_().merge(obj1, obj2);`

Merge 2 objects

<br>

##### `_().emulatejQuery();`

Emulate jQuery's `$` object

<br>

##### `_().toArray({my:'object',to:'array');`

String/Object to array!

<br>

##### `_().each([a:'b',c:'d'], function(i,v){ alert('key:'+i+', value:'+v);});`

Walk trough array, and perform callback

<br>

##### `Module: Multimedia`

Please see the [wiki](https://github.com/wesdegroot/_.js/wiki/module_multimedia).

<br >

##### `Module: isOnScreen`

Please see the [wiki](https://github.com/wesdegroot/_.js/wiki/module_isOnScreen).