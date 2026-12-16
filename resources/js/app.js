import './bootstrap';
import VoiceNote from './Message/Chats.js';

import {DownloadVideo,PlayVideo,DownloadDocument,GetImage} from "./Message/Chats.js";
import  uploadImageToCloudinary  from './Message/SendMessMiss.js';

window.VoiceNote = VoiceNote;
window.DownloadVideo=DownloadVideo;
window.PlayVideo=PlayVideo;
window.DownloadDocument=DownloadDocument;
window.GetImage=GetImage;

window.uploadImageToCloudinary=uploadImageToCloudinary;



