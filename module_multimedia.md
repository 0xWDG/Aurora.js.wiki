
                	     _    _____ 
            	        | |  / ____|
        	            | |  | (___  
    	            _   | |  \___  \ 
  	 ______    _   | |__| |  ____) |
 	|______|  (_)   \____/  |______/ 

# Module: Multimedia

#### Supports:
##### Audio:
* mp3 (audio/mpeg)
* <s>ogg (audio/ogg)</s>
* wav (audio/wav)

*Best supported in browsers `mp3`*

##### Video
* mp4 (video/mp4)
* <s>ogg (video/ogg)</s>
* webm (video/webm)

*Best supported in browsers `mp4`*
**removed ogg support, that is better for file reorganization**

#### Features
* Auto file reorganization (NO .OGG)
* Built in ad system
* Easy configuration/running
* Fast
* Customizable (via wrapper)

<br>
##### Standard how to use (with before, and after ads)

    <script type='text/javascript'>
      _().require('_multimedia', function() { 
        _('.myWrapper').multimedia({
          before: 'audio/before.mp3',
          file:   'audio/main.mp3',
          after:  'audio/after.mp3'
        });
      });
    </script>

<br>
##### multifiles (with before, and after ads)

    <script type='text/javascript'>
      _().require('_multimedia', function() { 
        _('.myWrapper').multimedia({
          before: 'audio/before.mp3',
          file:   ['audio/file1.mp3','audio/file2.mp3','audio/file3.mp3'],
          after:  'audio/after.mp3'
        });
      });
    </script>

<br>
##### **No** ads:

    <script type='text/javascript'>
      _().require('_multimedia', function() { 
        _('.myWrapper').multimedia({
          file:   'audio/main.mp3',
        });
      });
    </script>

<br>
##### ** Custom config (video) **

    <script type='text/javascript'>
      _().require('_multimedia', function() { 
        _('.myWrapper').multimedia({
          file:   'audio/main.mp4',
          options: {
           controls: true,    // controls (true=player visible)
           type:     'video', // the player knows the rest (always use type if using .ogg file!)
                              // with video the player is always visible 
          }
        });
      });
    </script>

<br>
##### ** custom config, player visible, audio **

    <script type='text/javascript'>
      _().require('_multimedia', function() { 
        _('.myWrapper').multimedia({
          file:   'audio/main.mp3',
          options: {
           autoplay: false // start manually.
          }
        });
      });
    </script>

<br>
##### Start (if autostart = off)

    _().multimedia_start();

<br>
##### Pause

    _().multimedia_pause();


<br>
##### Stop

    _().multimedia_stop();

<br>
##### Skip

    _().multimedia_skip();

<br>
*Not yet supported:*
Ads random (for playlists), sorry.

<br>
<br>
<br>

#### Nerd Talk
Default options:

    options = {
               autoplay: true,    // Automatic start playing?
               controls: false,   // Controls visible?
               visible:  false,   // Screen visible? [DEPRECATED]
               default:  true,    // Is it the default config? (unsettable)
               type:     'ERROR', // Media-Type. (Default: ERROR)
              };