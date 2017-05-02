                         _          
                        (_)         
                         _    _____ 
                        | |  / ____|
                        | |  | (___ 
                    _   | |  \___  \
     ______    _   | |__| |  ____) |
    |______|  (_)   \____/  |______/
                          v0.0.8 Beta
# Function on

#### `_('.wrapper').on(myEvent, callback)`
<br /><br /> On ... event<br /><br>

<br>

### 🌍 Universal function
This function is for the Command Line Interface and Websites!

<br>

#### Parameter list
<table><tr><td>Type</td><td>@var</td><td>Description</td><td>Required</td></tr><tr><td>object</td><td>object</td><td>Wrapper</td><td>Required</td></tr><tr><td>string</td><td>myEvent</td><td>event</td><td>Required</td></tr><tr><td>function|bool</td><td>callback</td><td>Function to use|remove</td><td>Required</td></tr></table><br>

#### Example:
`     _('.wrapper').html('x').on('mousemove', function () { console.log('moved'); })`<br><br>`     _('.wrapper').html('x').on('mousemove', true); // Remove.`<br><br>`     _('.wrapper').on('mousemove', function () { console.log('moved'); })`<br><br>`     _('.wrapper').on('mousemove', true); // Remove.`<br><br>

<br>

#### Returns:
null

<br>
<br><br>[Back to function list](https://github.com/wdg/_.js/wiki/Function%20List%20(Beta))
