#!/usr/bin/env python3
"""
S.E.N.T.I.N.E.L Demo Server Launcher
"""
import uvicorn

if __name__ == "__main__":
    print("🚀 Starting S.E.N.T.I.N.E.L Demo Server...")
    print("📍 Server will be available at: http://localhost:8000")
    print("📖 API Documentation: http://localhost:8000/docs")
    print("🔧 Press Ctrl+C to stop the server")
    print("-" * 50)
    
    uvicorn.run(
        "main:app",
        host="127.0.0.1",  # Use localhost instead of 0.0.0.0
        port=8000,
        reload=True,      # Enable auto-reload for development
        log_level="info"
    )
