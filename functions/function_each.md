                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___ 
    	            _   | |  \___  \
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/
# Function each

#### `_('.wrapper').each(myArr,callback_int)`
<br />Walk trough array and peform callback<br>
* @param object [object] Wrapper
* @param array myArr Array to walk trough
* @param function callback_int Callback function to call
* @return array
* @example _.each(['a','b','c'], function(i,v){alert('count '+i+', value: '+v);});
* @example _.each({a:'b',c:'d'}, function(i,v){alert('key '+i+', value: '+v);});

# Parameter list
<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>object</td><td>[object]</td><td>Wrapper</td><td>Optional</td></tr><tr><td>array</td><td>myArr</td><td>Array</td><td>Required</td></tr><tr><td>function</td><td>callback_int</td><td>Callback</td><td>Required</td></tr></table>
##### Example:
`_.each(['a','b','c'], function(i,v){alert('count '+i+', value: '+v);});`<br><br>`_.each({a:'b',c:'d'}, function(i,v){alert('key '+i+', value: '+v);});`<br><br>


##### Returns:
Array

<br><br>[Back to function list](https://github.com/wesdegroot/_.js/wiki/Function%20List)
