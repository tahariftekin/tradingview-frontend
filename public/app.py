from flask import Flask, request, jsonify
import sqlite3

app = Flask(__name__)

def init_db():
    conn = sqlite3.connect('users.db')
    c = conn.cursor()
    c.execute('''
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            surname TEXT,
            phone TEXT,
            email TEXT
        )
    ''')
    conn.commit()
    conn.close()

@app.route('/api/register', methods=['POST'])
def register():
    data = request.get_json()
    name = data.get('ad')
    surname = data.get('surname')
    phone = data.get('phone')
    email = data.get('email')

    conn = sqlite3.connect('users.db')
    c = conn.cursor()
    c.execute('INSERT INTO users (name, surname, phone, email) VALUES (?, ?, ?, ?)',
              (name, surname, phone, email))
    conn.commit()
    conn.close()

    return jsonify({'message': 'Registration successful!'})

if __name__ == '__main__':
    init_db()
    app.run(debug=True)