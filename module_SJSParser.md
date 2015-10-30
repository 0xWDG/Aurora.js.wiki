# _.js<sup>'s</sup> <b>S</b>imple <b>J</b>ava<b>S</b>cript <b>Parser</b><sup><sup>Beta</sup></sup>

---

Commands:
<table>
 <tr>
  <th>SJSParser Command</th>
  <th>JavaScript Command</th>
 </tr>
 <tr>
  <td>log</td>
  <td>(window.)console.log</td>
 </tr>
 <tr>
  <td>error</td>
  <td>(window.)console.error</td>
 </tr>
</table>

---

### Add Custom command (Plugin makers)<sup>Beta</sup> (Not done)

    if (typeof window._.SJSParser !== 'undefined') {
      window._.SJSParser.extend({command: 'myCmd', exec: 'mySuperCommand'});
    }