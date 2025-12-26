const { Server } = require("socket.io");
const { Client, LocalAuth, MessageMedia } = require("whatsapp-web.js");
const QRCode = require("qrcode");
const fs = require("fs");
const path = require("path");
const pool = require("./db");

let io;
let client;
let lastQR = null;
let isConnected = false;

const uploadBasePath = path.join("C:", "xampp", "htdocs", "mehul", "wpbulk", "uploads");
const imageDir = path.join(uploadBasePath, "images");
const pdfDir   = path.join(uploadBasePath, "pdfs");
const videoDir = path.join(uploadBasePath, "videos");
[uploadBasePath, imageDir, pdfDir, videoDir].forEach(d => { if(!fs.existsSync(d)) fs.mkdirSync(d, {recursive:true}); });

function initSocket(server){
    io = new Server(server, { cors: { origin: "*", methods: ["GET","POST"] } });

    client = new Client({ authStrategy: new LocalAuth(), puppeteer: { headless: true } });

    client.on("qr", async qr => {
        lastQR = await QRCode.toDataURL(qr);
        isConnected = false;
        io.emit("qr", lastQR);
        io.emit("status", "disconnected");
    });

    client.on("ready", () => {
        isConnected = true;
        io.emit("ready");
        io.emit("status", "connected");
    });

    client.on("disconnected", () => {
        isConnected = false;
        io.emit("status", "disconnected");
    });

    client.on("message", async msg => {
        io.emit("sent", { number: msg.from.replace("@c.us",""), status: "received" });

        let type = "text";
        let content = msg.body;

        // Handle media
        if(msg.hasMedia){
            const media = await msg.downloadMedia();
            type = media.mimetype.startsWith("image/") ? "image" :
                   media.mimetype === "application/pdf" ? "pdf" :
                   media.mimetype.startsWith("video/") ? "video" : "file";

            const ext = type === "image" ? "jpg" : type === "pdf" ? "pdf" : "mp4";
            const folder = type === "image" ? imageDir : type === "pdf" ? pdfDir : videoDir;
            const filename = Date.now() + "_" + msg.id.id + "." + ext;
            const filePath = path.join(folder, filename);
            fs.writeFileSync(filePath, Buffer.from(media.data, "base64"));
            content = filename;
        }

        try{
            await pool.query(
                `INSERT INTO messages 
                 (user_id, sender_number, receiver_number, message, type, direction, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, NOW())`,
                [null, msg.from.replace("@c.us",""), client.info.wid.user, content, type, "incoming"]
            );
        } catch(err){
            console.error("DB Error incoming:", err.message);
        }
    });

    client.initialize();

    io.on("connection", socket => {
        console.log("Client connected:", socket.id);
        if(lastQR && !isConnected) socket.emit("qr", lastQR);
        socket.emit("status", isConnected ? "connected" : "disconnected");
    });
}

function getClient(){ return client; }
function getIO(){ return io; }

module.exports = { initSocket, getClient, getIO };
