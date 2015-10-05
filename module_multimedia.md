
                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___  
    	            _   | |  \___  \ 
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/ 

# Module: Multimedia

# ~~~ DRAFT ~~~

#### Supports:
##### Audio:
* mp3 (audio/mpeg)
* ogg (audio/ogg)
* wav (audio/wav)

*Best supported in browsers `mp3`*

##### Video
* mp4 (video/mp4)
* ogg (video/ogg)
* webm (video/webm)

*Best supported in browsers `mp4`*

#### Features
* Auto file reorganization (NO .OGG)

Standard how to use (with before, and after ads)

    <script type="text/javascript">
      _().require("_multimedia", function() { 
        _('.myWrapper').multimedia({
          before: 'audio/before.mp3',
          file:   'audio/main.mp3',
          after:  'audio/after.mp3'
        });
      });
    </script>

**No** ads:

    <script type="text/javascript">
      _().require("_multimedia", function() { 
        _('.myWrapper').multimedia({
          file:   'audio/main.mp3',
        });
      });
    </script>

** Custom config (video) **

    <script type="text/javascript">
      _().require("_multimedia", function() { 
        _('.myWrapper').multimedia({
          file:   'audio/main.mp4',
          options: {
           controls: true,    // controls (true=player visible)
           width:    '500px', // the player's width
           height:   '500px', // the player's height
           type:     'video', // the player knows the rest (always use type if using .ogg file!)
                              // with video the player is always visible 
          }
        });
      });
    </script>

** custom config, player visible, audio **

    <script type="text/javascript">
      _().require("_multimedia", function() { 
        _('.myWrapper').multimedia({
          file:   'audio/main.mp3',
          options: {
           visible: true,     // the player's visibility (true=visible, false=hidden)
           width:   '50px',   // the player's width
           height:  '20px',   // the player's height
          }
        });
      });
    </script>

#### Nerd Talk
Default options:

          options       = {
                            autoplay: true,    // Automatic start playing?
                            controls: false,   // Controls visible?
                            visible:  false,   // Screen visible?
                            default:  true,    // Is it the default config? (unsettable)
                            type:     'ERROR', // Media-Type. (Default: ERROR)
                          };
