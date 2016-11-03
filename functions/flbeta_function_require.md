                         _          
                        (_)         
                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___ 
    	            _   | |  \___  \
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/
 	                     v0.0.8 Beta
# Function require

#### `_.require(jsArray, Callback, local)`
<br /><br /> Load/Require a javascript file<br /> if a file is starting with _ then it is a _.js module<br /> DO not use _ as first character on own modules! (unless you do a pull request.)<br /><br>

#### 🕸 Web Only
This function is only for websites

<br>

#### 🌍 Universal function
This function is for the Command Line Interface and Websites!

<br>

#### Parameter list
<table><tr><td>For</td><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>object</td><td>[object]</td><td>Wrapper</td><td>Optional</td></tr><tr><td>string|array</td><td>jsArray</td><td>the array of files to load (or string)</td><td>Required</td></tr><tr><td>function</td><td>Callback</td><td>the Callback function</td><td>Required</td></tr><tr><td>bool</td><td>[local]</td><td>if set to true then load the local copy.</td><td>Optional</td></tr></table><br>

#### Example:
`     _.require(['a', 'r', 'ra', 'y'], function () { doSomeThing(); })`<br><br>

<br>

#### Returns:
null

<br>
<br><br>[Back to function list](https://github.com/wdg/_.js/wiki/Function%20List%20(Beta))
