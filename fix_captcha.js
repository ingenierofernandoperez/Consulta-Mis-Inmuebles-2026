const fs = require('fs');
let file = 'public/assets/frontoffice/assets/slidercaptcha/longbow.slidercaptcha.min.js';
let content = fs.readFileSync(file, 'utf8');
content = content.replace('t=new Image;t.crossOrigin=" Anonymous\\;u=0;t.onload=function(){', 't=new Image;t.crossOrigin="Anonymous";u=0;t.onload=function(){');
fs.writeFileSync(file, content);
