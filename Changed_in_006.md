
                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___  
    	            _   | |  \___  \ 
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/ 

# Changed in v0.0.6

## Fixed
##### `_.(...)`
Yes we're global since v0.0.6! [Issue #12](https://github.com/wesdegroot/_.js/issues/12)

<br>

## Changed
##### `_().require(...)`

* Tries now to catch up module if running local, and a local copy does not exists.
* `_().require('_myLocalCopy', function(){...}, true);` to load a local copy of a module.

<br>

## New
##### `_().type(...)`
Get type of object

<br>

##### `_().isFunction(...)`
is it a function

<br>

##### `_().error(...)`
Trow a error

<br>

##### `_().isArray(...)`

Is it a array? `_().isArray(['my', 'array']);`

<br>

##### `_().extend(...)`
DOES NOT WORK....

<br>

##### `_.on(...)`

On Event (example `html`).

    _('.wrapper').html('x').on('click', function(){alert('clicked');});

    _('.wrapper').html('x').on('mousemove', function(){console.log('moved');});

    _('.wrapper').html('x').on('mousemove', true); // Remove.

    // but the onClick is still useable!

OR

    _('.wrapper').on('click', function(){alert('clicked');});

    _('.wrapper').on('mousemove', function(){console.log('moved');});

    _('.wrapper').on('mousemove', true); // Remove.

    // but the onClick is still useable!


# Removed
##### `_._(value, setValue);`

setValue is removed.

New usage: `_._('value');`
