function palindrome(string) {
  return string === string.split("").reverse().join("")
}

console.log(palindrome('level'));

Array.prototype.evenValues = function () {
  let response = [];
  this.forEach(value => {
    if (value % 2 === 0) {
      response.push(value)
    }
  });
  return response;
};

console.log([1, 2, 3, 4, 5, 6].evenValues());


let obj = [
  {
    id: 1,
    label: 'a',
    nodes: [
      {
        id: 2,
        label: 'B',
        nodes: [
          {
            id: 5,
            label: 'E',
            nodes: []
          },
          {
            id: 6,
            label: 'F',
            nodes: []
          },
          {
            id: 7,
            label: 'G',
            nodes: []
          }
        ]
      }, {
        id: 3,
        label: 'C',
        nodes: []
      },
      {
        id: 4,
        label: 'D',
        nodes: [
          {
            id: 8,
            label: 'H',
            nodes: []
          },
          {
            id: 9,
            label: 'I',
            nodes: []
          }
        ]
      }
    ]
  }
];

let jsonObj = JSON.stringify(obj)

let xhttp = new XMLHttpRequest();
let responseObj = {};

xhttp.onreadystatechange = function() {
  /*if (this.readyState == 4 && this.status == 200) {
   document.getElementById("demo").innerHTML = this.responseText;
   }*/
  responseObj = JSON.parse(jsonObj)
};

xhttp.open("GET", "#", true);
xhttp.send(jsonObj);

console.log(responseObj)


function problem3(id, objects) {
  objects.forEach(value => {

  });
  if (obj.id === id) {
    return obj.label
  }

  problem3()
}
