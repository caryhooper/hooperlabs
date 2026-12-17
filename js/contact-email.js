(function () {
  var u = "hooper";
  var j = "labsllc";
  var d = "gmai";
  var x = "l.com";
  var e = u + j + "@" + d + x;
  var a = document.createElement("a");
  a.href = "mailto:" + e;
  a.textContent = e;
  document.getElementById("contact-email").appendChild(a);
})();
