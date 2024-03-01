"use strict";
function DatacapWebToken() {}
function getXHR() {
    var n = null;
    return window.XMLHttpRequest ? n = new XMLHttpRequest : window.ActiveXObject && (n = new ActiveXObject("Microsoft.XMLHTTP")),
    n
}
function MonetaryWebToken() {
    DatacapWebToken()
}
DatacapWebToken.requestToken = function(n, t, i) {
    var c = "Payment form controls must not have ID or NAME attributes", l = "Missing payment form controls", r = {}, f = document.getElementById(t), e, a, o, v, s, y, h, p;
    if (!f) {
        r.Error = "Unable to find payment form with ID = " + t;
        i(r);
        return
    }
    if (e = f.querySelector("input[data-token=card_number]"),
    !e) {
        r.Error = l;
        i(r);
        return
    }
    if (e.getAttribute("id") !== null || e.getAttribute("name") !== null) {
        r.Error = c;
        i(r);
        return
    }
    if (a = e.value,
    a = a.replace(/[^0-9]/g, ""),
    o = f.querySelector("[data-token=exp_month]"),
    !o) {
        r.Error = l;
        i(r);
        return
    }
    if (o.getAttribute("id") !== null || o.getAttribute("name") !== null) {
        r.Error = c;
        i(r);
        return
    }
    if (v = o.value,
    s = f.querySelector("[data-token=exp_year]"),
    !s) {
        r.Error = l;
        i(r);
        return
    }
    if (s.getAttribute("id") !== null || s.getAttribute("name") !== null) {
        r.Error = c;
        i(r);
        return
    }
    if (y = s.value,
    h = f.querySelector("input[data-token=cvv]"),
    !h) {
        r.Error = l;
        i(r);
        return
    }
    if (h.getAttribute("id") !== null || h.getAttribute("name") !== null) {
        r.Error = c;
        i(r);
        return
    }
    var w = h.value
      , b = {
        Account: a,
        ExpirationMonth: v,
        ExpirationYear: y,
        CVV: w
    }
      , u = getXHR();
    u.onreadystatechange = function() {
        if (u.readyState === 4) {
            if (u.status !== 200) {
                r.Error = u.responseText.split(':[').pop().split(']')[0].replace(/['"]+/g,'').split(',');
                i(r);
                return
            }
            r = JSON.parse(u.responseText);
            i(r)
        }
    }
    ;
    p = JSON.stringify(b);
    u.open("POST", "https://token-cert.dcap.com/v1/otu", !0);
    u.setRequestHeader("Authorization", n);
    u.setRequestHeader("Content-Type", "application/json");
    u.send(p)
}
;
DatacapWebToken.validateCardNumber = function(n) {
    return function(t) {
        for (var u = t.length, f = 1, i = 0, r; u; )
            r = parseInt(t.charAt(--u), 10),
            i += (f ^= 1) ? n[r] : r;
        return i && i % 10 == 0
    }
}([0, 2, 4, 6, 8, 1, 3, 5, 7, 9]);
DatacapWebToken.validateExpirationDate = function(n, t) {
    var i, r;
    try {
        if (i = new Date,
        n = String(n),
        t = String(t),
        r = new RegExp("^0[1-9]|1[0-2]$"),
        !r.test(n))
            return !1;
        if (t.length !== 4)
            if (t.length == 2)
                t = "20" + t;
            else
                return !1;
        return t < i.getFullYear() ? !1 : t === i.getFullYear().toString() && n < i.getMonth() + 1 ? !1 : !0
    } catch (u) {
        return !1
    }
}
;
DatacapWebToken.validateCVV = function(n) {
    try {
        n = String(n);
        var t = new RegExp("^[0-9]{3,4}$");
        return t.test(n)
    } catch (i) {
        return !1
    }
}
;
MonetaryWebToken.requestToken = function(n, t, i) {
    return DatacapWebToken.requestToken(n, t, i)
}
;
MonetaryWebToken.validateCardNumber = function(n) {
    return DatacapWebToken.validateCardNumber(n)
}
;
MonetaryWebToken.validateExpirationDate = function(n, t) {
    return DatacapWebToken.validateExpirationDate(n, t)
}
;
MonetaryWebToken.validateCVV = function(n) {
    return DatacapWebToken.validateCVV(n)
}