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
</table>##### Example:
`_.each(['a','b','c'], function(i,v){alert('count '+i+', value: '+v);});`<br><br>`_.each({a:'b',c:'d'}, function(i,v){alert('key '+i+', value: '+v);});`<br><br>

<br><br>[Back to function list](https://github.com/wesdegroot/_.js/wiki/Function%20List)
