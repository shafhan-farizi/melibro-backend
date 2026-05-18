<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
  </head>
  <body>
    {{ $snapToken }}
    <button id="pay-button">Pay!</button>
    <script type="text/javascript">
      var payButton = document.getElementById('pay-button');
      payButton.addEventListener('click', function () {
        snap.pay('{{ $snapToken }}', {
          onSuccess: function(result){ alert("Sukses!"); },
          onPending: function(result){ alert("Pending!"); },
          onError: function(result){ alert("Gagal!"); }
        });
      });
    </script>
  </body>
</html>