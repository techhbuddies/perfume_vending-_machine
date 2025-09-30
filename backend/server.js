const express = require('express');
const bodyParser = require('body-parser');
const QRCode = require('qrcode');

const app = express();
app.use(bodyParser.json());

// Example port
const PORT = 5000;

// Dummy UPI merchant info
const UPI_MERCHANT = '9834294729@axl';
const MERCHANT_NAME = 'Freshify';

// POST /create-order
app.post('/create-order', async (req, res) => {
  try {
    const { perfumeId, amount } = req.body;

    if (!perfumeId || !amount) {
      return res.status(400).json({ error: 'Perfume ID or amount missing' });
    }

    // Build UPI payment URL (auto-fills amount in UPI apps)
    // UPI URL format: upi://pay?pa=merchant_upi_id&pn=merchant_name&am=amount&cu=INR
    const upiUrl = `upi://pay?pa=${UPI_MERCHANT}&pn=${encodeURIComponent(MERCHANT_NAME)}&am=${amount}&cu=INR`;

    // Generate QR code data URL
    const qrCodeDataUrl = await QRCode.toDataURL(upiUrl);

    // Respond with QR image and amount
    res.json({
      qrCode: qrCodeDataUrl,
      amount
    });

  } catch (err) {
    console.error(err);
    res.status(500).json({ error: 'Server error generating QR' });
  }
});

app.listen(PORT, () => console.log(`Server running on port ${5000}`));
