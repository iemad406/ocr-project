from flask import Flask, request, jsonify
import os
import requests as rq
from dotenv import load_dotenv
load_dotenv()
app = Flask(__name__)
@app.route('/upload', methods=['POST'])
def uploadFile():
    if request.method!="POST":
         return jsonify({'message':'Not allowed'}), 405
    if not request.is_json:
         return jsonify({'message':"Accebt only json"}), 400
    
    jsonData = request.get_json()
    file = jsonData.get('file')
    payLoad={
        'isOverlayRequired':False,
        "apiKey":os.getenv('OCR_API_KEY'),
        "language":'ara'
    }  
    try:
        with open(file,'rb')  as f:
                r=rq.post(os.getenv('OCR_END_POINT'),files={file: f},data=payLoad)
        res=r.content.decode()        
        return jsonify({
             'message':"OK",
             'data':res
        })  
    except Exception as e:
         return jsonify({'error':f"There is an error:{e}"})

if __name__ == "__main__":
    app.run(debug=True,port=5000)      
