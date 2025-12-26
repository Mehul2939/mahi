const express = require("express");
const router = express.Router();
const multer = require("multer");
const path = require("path");
const fs = require("fs");
const { MessageMedia } = require("whatsapp-web.js");
const { getClient, getIO } = require("../whatsappClient");
const pool = require("../db");

// Upload folders
const uploadBasePath = path.join("C:", "xampp", "htdocs", "mehul", "wpbulk", "uploads");
const imageDir = path.join(uploadBasePath, "images");
const pdfDir   = path.join(uploadBasePath, "pdfs");
const videoDir = path.join(uploadBasePath, "videos");
[uploadBasePath, imageDir, pdfDir, videoDir].forEach(d => {
    if (!fs.existsSync(d)) fs.mkdirSync(d, { recursive: true });
});

// Multer config
const storage = multer.diskStorage({
    destination: (req, file, cb) => {
        if (file.mimetype.startsWith("image/")) cb(null, imageDir);
        else if (file.mimetype === "application/pdf") cb(null, pdfDir);
        else if (file.mimetype.startsWith("video/")) cb(null, videoDir);
        else cb(new Error("Invalid file type"));
    },
    filename: (req, file, cb) => cb(null, Date.now() + "_" + file.originalname.replace(/\s+/g, "_"))
});
const upload = multer({ storage, limits: { fileSize: 50 * 1024 * 1024 } }); // 50MB limit

// Send message API
router.post(
    "/send",
    upload.fields([
        { name: "images", maxCount: 4 },
        { name: "pdfs", maxCount: 2 },
        { name: "videos", maxCount: 2 }
    ]),
    async (req, res) => {
        const client = getClient();
        const io = getIO();

        if (!client || !client.info) return res.status(400).json({ error: "WhatsApp not ready" });

        let { contacts, message } = req.body;
        if (typeof contacts === "string") contacts = JSON.parse(contacts);

        const images = req.files?.images || [];
        const pdfs = req.files?.pdfs || [];
        const videos = req.files?.videos || [];

        const results = [];

        for (let number of contacts) {
            try {
                // TEXT
                if (message) {
                    await client.sendMessage(`${number}@c.us`, message);
                    await pool.query(
                        `INSERT INTO messages 
                         (user_id, sender_number, receiver_number, message, type, direction, created_at)
                         VALUES (?, ?, ?, ?, ?, ?, NOW())`,
                        [null, client.info.wid.user, number, message, "text", "outgoing"]
                    );
                }

                // IMAGES
                for (let img of images) {
                    const media = MessageMedia.fromFilePath(img.path);
                    await client.sendMessage(`${number}@c.us`, media);
                    await pool.query(
                        `INSERT INTO messages 
                         (user_id, sender_number, receiver_number, message, type, direction, created_at)
                         VALUES (?, ?, ?, ?, ?, ?, NOW())`,
                        [null, client.info.wid.user, number, img.filename, "image", "outgoing"]
                    );
                }

                // PDFs
                for (let pdf of pdfs) {
                    const media = MessageMedia.fromFilePath(pdf.path);
                    await client.sendMessage(`${number}@c.us`, media);
                    await pool.query(
                        `INSERT INTO messages 
                         (user_id, sender_number, receiver_number, message, type, direction, created_at)
                         VALUES (?, ?, ?, ?, ?, ?, NOW())`,
                        [null, client.info.wid.user, number, pdf.filename, "pdf", "outgoing"]
                    );
                }

                // VIDEOS
                for (let video of videos) {
                    const media = MessageMedia.fromFilePath(video.path);
                    await client.sendMessage(`${number}@c.us`, media);
                    await pool.query(
                        `INSERT INTO messages 
                         (user_id, sender_number, receiver_number, message, type, direction, created_at)
                         VALUES (?, ?, ?, ?, ?, ?, NOW())`,
                        [null, client.info.wid.user, number, video.filename, "video", "outgoing"]
                    );
                }

                results.push({ number, status: "success" });
                io?.emit("sent", { number, status: "success" });

            } catch (err) {
                console.error(err);
                results.push({ number, status: "failed", error: err.message });
                io?.emit("sent", { number, status: "failed" });
            }
        }

        res.json({ success: true, results });
    }
);

module.exports = router;
