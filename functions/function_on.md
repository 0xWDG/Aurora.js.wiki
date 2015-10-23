                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___ 
    	            _   | |  \___  \
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/
# Function on

#### `_('.wrapper').on(myEvent,callback)`
<br />On ... event<br>
* @param object [object] Wrapper
* @param string myEvent event
* @param function|bool callback Function to use|remove
* @return null
* @example _('.wrapper').html('x').on('mousemove', function(){console.log('moved');});
* @example _('.wrapper').html('x').on('mousemove', true); // Remove.
* @example _('.wrapper').on('mousemove', function(){console.log('moved');});
* @example _('.wrapper').on('mousemove', true); // Remove.

# Parameter list
<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>object</td><td>[object]</td><td>Wrapper</td><td>Optional</td></tr><tr><td>string</td><td>myEvent</td><td>event</td><td>Required</td></tr><tr><td>function|bool</td><td>callback</td><td>Function</td><td>Required</td></tr></table>
##### Example:
`_('.wrapper').html('x').on('mousemove', function(){console.log('moved');});`<br><br>`_('.wrapper').html('x').on('mousemove', true); // Remove.`<br><br>`_('.wrapper').on('mousemove', function(){console.log('moved');});`<br><br>`_('.wrapper').on('mousemove', true); // Remove.`<br><br>


##### Returns:
Array

<br><br>[Back to function list](https://github.com/wesdegroot/_.js/wiki/Function%20List)
