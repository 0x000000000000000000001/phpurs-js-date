const fs = require('fs');
const jsonStr = fs.readFileSync('output/Data.Semiring.Generic/corefn.json', 'utf8');
const json = JSON.parse(jsonStr);

// Let's find the first ConstructorBinder
let found = null;
function traverse(obj) {
  if (found) return;
  if (typeof obj !== 'object' || obj === null) return;
  if (Array.isArray(obj)) {
    for (let el of obj) traverse(el);
  } else {
    if (obj.binderType === 'ConstructorBinder') {
      found = obj;
      return;
    }
    for (let key in obj) traverse(obj[key]);
  }
}
traverse(json);

console.log(JSON.stringify(found.name, null, 2));

