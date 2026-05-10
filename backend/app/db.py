import sqlite3
from flask import g, current_app


def get_db():
    if "db" not in g:
        g.db = sqlite3.connect(current_app.config["DATABASE_PATH"])
        g.db.row_factory = sqlite3.Row
    return g.db


def close_db(e=None):
    db = g.pop("db", None)
    if db is not None:
        db.close()


def query_all(sql, params=()):
    cursor = get_db().execute(sql, params)
    rows = cursor.fetchall()
    cursor.close()
    return [dict(row) for row in rows]


def query_one(sql, params=()):
    cursor = get_db().execute(sql, params)
    row = cursor.fetchone()
    cursor.close()
    return dict(row) if row else None
