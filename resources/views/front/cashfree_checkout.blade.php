<!DOCTYPE html>
<html>
<head>

<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>

</head>

<body>

<script>

const cashfree = Cashfree({
    mode: "sandbox"
});

let checkoutOptions = {
    paymentSessionId: "{{ $paymentSessionId }}",
    redirectTarget: "_self",
};

cashfree.checkout(checkoutOptions);

</script>

</body>
</html>