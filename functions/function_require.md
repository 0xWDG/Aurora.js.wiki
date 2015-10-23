                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___ 
    	            _   | |  \___  \
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/
# Function require

#### `_('.wrapper').require(jsArray,Callback,local)`
<br />Load/Require a javascript file<br />if a file is starting with _ then it is a _.js module<br />DO not use _ as first character on own modules! (unless you do a pull request.)<br>
* @param object [object] Wrapper
* @param string|array jsArray the array of files to load (or string)
* @param function Callback the Callback function
* @param [bool] [local] if set to true then load the local copy.
* @return null
* @example _.require(['a','r','ra','y'], function(){doSomeThing();});

# Parameter list
<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>object</td><td>[object]</td><td>Wrapper</td><td>Optional</td></tr><tr><td>string|array</td><td>jsArray</td><td>the</td><td>Required</td></tr><tr><td>function</td><td>Callback</td><td>the</td><td>Required</td></tr><tr><td>[bool]</td><td>[local]</td><td>if</td><td>Optional</td></tr></table>
##### Example:
`_.require(['a','r','ra','y'], function(){doSomeThing();});`<br><br>


##### Returns:
Array

<br><br>[Back to function list](https://github.com/wesdegroot/_.js/wiki/Function%20List)
