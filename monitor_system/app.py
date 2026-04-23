from flask import Flask, request, jsonify, send_file
import datetime
import json

app = Flask(__name__)

# مسار استقبال البيانات من الإضافة
@app.route('/log', methods=['POST', 'OPTIONS'])
def receive_log():
    if request.method == 'OPTIONS':
        return '', 200 # الرد على فحص الأمان من المتصفح
        
    data = request.json
    if data:
        # إضافة الـ IP والوقت تلقائياً في بايثون
        data['server_ip'] = request.remote_addr
        data['timestamp'] = datetime.datetime.now().strftime("%Y-%m-%d %H:%M:%S")
        
        # حفظ السطر في ملف السجلات
        log_entry = json.dumps(data, ensure_ascii=False) + "\n"
        with open('logs.txt', 'a', encoding='utf-8') as f:
            f.write(log_entry)
        return jsonify({"status": "success"}), 200
        
    return jsonify({"status": "error"}), 400

# مسار الصفحة الرئيسية
@app.route('/')
def dashboard():
    return send_file('index.html')

# مسار جلب السجلات
@app.route('/get_logs', methods=['GET'])
def get_logs():
    try:
        with open('logs.txt', 'r', encoding='utf-8') as f:
            return f.read()
    except FileNotFoundError:
        return ""

if __name__ == '__main__':
    app.run(port=5000)