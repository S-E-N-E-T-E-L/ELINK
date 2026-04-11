"""
Elink RAG GUI - Interactive Testing Interface
Real-time testing of the RAG system with Tkinter GUI
"""

import tkinter as tk
from tkinter import ttk, scrolledtext, messagebox
import threading
import sys
import os

# Add current directory to path for imports
sys.path.append(os.path.dirname(os.path.abspath(__file__)))

try:
    # Import RAG system directly 
    import sys
    import os
    sys.path.append(os.path.dirname(os.path.abspath(__file__)))
    
    # Create RAG system inline to avoid import issues
    from typing import List, Dict, Optional, Tuple
    import numpy as np
    from dataclasses import dataclass
    
    # For vector operations and embeddings - DISABLED for faster loading
    # try:
    #     from sentence_transformers import SentenceTransformer
    #     import faiss
    #     EMBEDDINGS_AVAILABLE = True
    # except ImportError:
    #     EMBEDDINGS_AVAILABLE = False
    #     print("Warning: sentence-transformers and faiss not installed. Using fallback similarity.")

    # Force fallback mode for instant loading
    EMBEDDINGS_AVAILABLE = False
    
    @dataclass
    class KnowledgeEntry:
        """Knowledge base entry for RAG system"""
        id: str
        title: str
        content: str
        category: str
        keywords: List[str]
        embedding: Optional[np.ndarray] = None
    
    class ElinkRAGSystem:
        """RAG system for Elink platform assistance"""
        
        def __init__(self):
            self.knowledge_base: List[KnowledgeEntry] = []
            self.embedding_model = None
            self.index = None
            self._initialize_embeddings()
            self._load_knowledge_base()
        
        def _initialize_embeddings(self):
            """Initialize embedding model for semantic search"""
            if EMBEDDINGS_AVAILABLE:
                try:
                    self.embedding_model = SentenceTransformer('all-MiniLM-L6-v2')
                    print("✓ Embedding model loaded successfully")
                except Exception as e:
                    print(f"Warning: Could not load embedding model: {e}")
                    self.embedding_model = None
        
        def _load_knowledge_base(self):
            """Load comprehensive knowledge base about Elink"""
            knowledge_data = [
                {
                    "id": "network_growth",
                    "title": "Increasing Your Network Reach",
                    "category": "growth",
                    "content": "To increase your reach on E-LINK: 1) Build genuine referrals (quality over quantity), 2) Complete high-trust tasks to improve your score, 3) Join multiple campaigns and communities, 4) Share your referral link on social platforms, 5) Participate in group quests for network exposure, 6) Use Social Passport NFT to unlock premium visibility. Higher trust scores (80+) give you 3x more referral rewards and better campaign access.",
                    "keywords": ["reach", "network", "growth", "visibility", "exposure", "referrals", "campaigns", "social", "influence"]
                },
                {
                    "id": "common_mistakes",
                    "title": "Common Mistakes to Avoid",
                    "category": "mistakes",
                    "content": "Avoid these common mistakes: 1) Using multiple accounts (will be flagged), 2) Submitting fake engagement, 3) Spamming referral links, 4) Using bots or automation, 5) Incomplete task submissions, 6) Missing deadlines. These actions will reduce your trust score and may lead to account suspension.",
                    "keywords": ["mistakes", "avoid", "spam", "fake", "bots", "suspension", "penalties"]
                },
                {
                    "id": "rewards_system",
                    "title": "Earning Rewards",
                    "category": "rewards",
                    "content": "Earn SNTL tokens by: 1) Completing quests (5-50 SNTL per quest), 2) Successful referrals (10 SNTL per verified referral), 3) Daily engagement (1-5 SNTL), 4) Trust score bonuses (up to 100 SNTL monthly for 90+ score). Rewards are claimable instantly and can be withdrawn to your wallet.",
                    "keywords": ["rewards", "earnings", "sntl tokens", "quests", "referrals", "withdrawal"]
                },
                {
                    "id": "referral_system",
                    "title": "How does Referal work?",
                    "category": "referral",
                    "content": "Invite others using your unique referral link to earn 10 SNTL per verified referral. Referrals must complete at least one quest to be verified. You earn 5% bonus from your referrals' quest earnings. High trust score users (80+) earn 15% instead of 5%.",
                    "keywords": ["referral", "referal", "invite", "link", "bonus", "verification", "earnings"]
                },
                {
                    "id": "platform_overview",
                    "title": "What is E-LINK?",
                    "category": "platform",
                    "content": "E-LINK is a Web3-based referral and engagement platform where users can earn rewards by completing tasks like joining campaigns, social media engagement, and community participation. Each user has a trust score based on task completion quality, referral authenticity, and activity consistency.",
                    "keywords": ["platform", "overview", "web3", "referral", "engagement", "rewards"]
                },
                {
                    "id": "trust_score",
                    "title": "How Trust Score Works",
                    "category": "trust",
                    "content": "Your trust score ranges from 0-100 and is calculated based on: task completion quality (40%), referral authenticity (35%), and activity consistency (25%). Higher trust scores unlock better rewards and increase referral bonuses. Tasks may be rejected if spam activity, fake referrals, or incomplete actions are detected.",
                    "keywords": ["trust score", "reputation", "quality", "authenticity", "consistency", "rejection"]
                }
            ]
            
            # Create knowledge entries
            for data in knowledge_data:
                entry = KnowledgeEntry(
                    id=data["id"],
                    title=data["title"],
                    content=data["content"],
                    category=data["category"],
                    keywords=data["keywords"]
                )
                self.knowledge_base.append(entry)
            
            print(f"✓ Knowledge base loaded with {len(self.knowledge_base)} entries")
        
        def _fallback_search(self, query: str, top_k: int = 3):
            """Fallback keyword-based search with improved scoring"""
            query_lower = query.lower()
            query_words = set(query_lower.split())
            
            # print(f"DEBUG: Processing query: '{query_lower}'")  # Debug disabled
            scored_entries = []
            for entry in self.knowledge_base:
                score = 0.0
                
                # Check title match (highest priority)
                if "referal" in query_lower and "referal" in entry.title.lower():
                    score += 20.0  # Special bonus for "referal" in title
                    # print(f"DEBUG: Special referal title match for '{entry.title}': +20.0")  # Debug disabled
                elif query_lower in entry.title.lower():
                    score += 15.0  # Increased from 10.0
                    # print(f"DEBUG: Title match for '{entry.title}': +15.0")  # Debug disabled
                
                # Check keyword matches (high priority)
                for keyword in entry.keywords:
                    if keyword.lower() in query_lower:
                        # Exact keyword match gets high score
                        if "reach" in query_lower and "reach" in keyword.lower():
                            score += 8.0
                            # print(f"DEBUG: Reach keyword match for '{entry.title}': +8.0")  # Debug disabled
                        elif "referral" in query_lower and "referral" in keyword.lower():
                            score += 8.0
                            # print(f"DEBUG: Referral keyword match for '{entry.title}': +8.0")  # Debug disabled
                        elif "referal" in query_lower and "referal" in keyword.lower():
                            score += 12.0  # Higher score for exact "referal" match
                            # print(f"DEBUG: Referal keyword match for '{entry.title}': +12.0")  # Debug disabled
                        else:
                            score += 5.0
                            # print(f"DEBUG: General keyword match for '{entry.title}': +5.0")  # Debug disabled
                    elif any(word in keyword.lower() for word in query_words):
                        score += 2.0
                
                # Check content matches (medium priority)
                content_lower = entry.content.lower()
                if query_lower in content_lower:
                    score += 3.0
                
                # Check word overlap (low priority)
                content_words = set(content_lower.split())
                word_overlap = len(query_words.intersection(content_words))
                score += word_overlap * 0.2
                
                # Bonus for exact phrase matches in keywords
                if any(query_lower == keyword.lower() for keyword in entry.keywords):
                    score += 10.0
                
                if score > 0:
                    scored_entries.append((entry, score))
                    # print(f"DEBUG: Final score for '{entry.title}': {score}")  # Debug disabled
            
            # Sort by score and return top_k
            scored_entries.sort(key=lambda x: x[1], reverse=True)
            # print(f"DEBUG: Sorted results: {[(entry.title, score) for entry, score in scored_entries[:top_k]]}")  # Debug disabled
            return scored_entries[:top_k]
        
        def _generate_template_response(self, query: str, context: List[KnowledgeEntry]) -> str:
            """Generate template-based response"""
            if not context:
                return "I'm sorry, I don't have information about that topic. Please ask questions specifically about Elink features like rewards, trust scores, referrals, or task completion."
            
            # Check if it's a specific type of question
            query_lower = query.lower()
            
            # Find the most relevant entry based on query type and content
            main_entry = context[0]  # Default to first entry
            
            # Check for specific keyword combinations and find best matching entry
            if "avoid" in query_lower and "mistake" in query_lower:
                # Look for mistake-related entry
                for entry in context:
                    if "mistake" in entry.title.lower() or "avoid" in entry.title.lower():
                        main_entry = entry
                        break
                return f"**Important Information**\n\n{main_entry.content}\n\n*Focus on quality over quantity to maintain a good trust score. Avoid using multiple accounts, fake engagement, or spamming referral links.*"
            
            # Check for reach-related queries
            elif "reach" in query_lower:
                # Look for reach-related entry
                for entry in context:
                    if "reach" in entry.title.lower() or "network" in entry.title.lower():
                        main_entry = entry
                        break
                return f"**{main_entry.title}**\n\n{main_entry.content}\n\n*Is there anything specific about this you'd like to know more about?*"
            
            # Check for referral-related queries (handle common misspellings)
            elif "referral" in query_lower or "referal" in query_lower:
                # Look for referral-related entry first
                for entry in context:
                    if "referal" in entry.title.lower() or "referral" in entry.title.lower():
                        main_entry = entry
                        break
                return f"**{main_entry.title}**\n\n{main_entry.content}\n\n*This is the referral system information you requested.*"
            
            # Check for start-related queries
            elif any(word in query_lower for word in ["start", "begin", "new", "first"]):
                # Look for overview/getting started entry
                for entry in context:
                    if "overview" in entry.title.lower() or "what is" in entry.title.lower() or "e-link" in entry.title.lower():
                        main_entry = entry
                        break
                return f"**Getting Started**\n\n{main_entry.content}\n\n*Welcome to E-LINK! You're on the right track.*"
            
            # Then check for other question types (lower priority)
            elif any(word in query_lower for word in ["how", "what", "why", "explain"]):
                return f"**{main_entry.title}**\n\n{main_entry.content}\n\n*Is there anything specific about this you'd like to know more about?*"
            
            else:
                return f"**{main_entry.title}**\n\n{main_entry.content}\n\n*This should help answer your question. Let me know if you need more details!*"
        
        def query(self, user_query: str, max_context_entries: int = 3) -> Dict:
            """Process user query and generate response"""
            # Clean and validate query
            if not user_query or len(user_query.strip()) < 3:
                return {
                    "response": "Please ask a specific question about Elink. For example: 'How do I earn rewards?' or 'What is a trust score?'",
                    "sources": [],
                    "confidence": 0.0,
                    "query_type": "invalid"
                }
            
            # Check if query is Elink related
            sentinel_keywords = [
                "snetel", "sentinel", "senetel", "s.e.n.t.i.n.e.l", "s.e.n.e.t.e.l",
                "elink", "e-link", "reward", "rewards", "trust", "trust score", "referral", "referrals", 
                "task", "tasks", "quest", "quests", "token", "tokens", "sntl", 
                "web3", "nft", "blockchain", "crypto", "cryptocurrency",
                "start", "begin", "get started", "welcome", "beginner", "new",
                "earn", "earning", "make money", "income", "payment", "withdraw",
                "how", "what", "why", "explain", "help", "guide", "tutorial",
                "avoid", "mistake", "mistakes", "problem", "issues", "trouble", 
                "reach", "network", "growth", "visibility", "influence", "exposure",
                "campaign", "campaigns", "social", "media", "community", "group",
                "security", "safety", "protect", "wallet", "private key", "seed",
                "score", "rating", "reputation", "authenticity", "quality", 
                "bonus", "staking", "analytics", "passport", "ai assistant"
            ]
            query_lower = user_query.lower()
            
            if not any(keyword in query_lower for keyword in sentinel_keywords):
                return {
                    "response": "I can only help with Elink-related queries. Please ask questions about the platform's features, rewards, trust scores, or how to avoid mistakes.",
                    "sources": [],
                    "confidence": 0.0,
                    "query_type": "out_of_scope"
                }
            
            # Search for relevant knowledge
            initial_candidates = self._fallback_search(user_query, max_context_entries)
            
            if not initial_candidates:
                return {
                    "response": "I don't have specific information about that topic. Try asking about rewards, trust scores, referrals, or task completion.",
                    "sources": [],
                    "confidence": 0.0,
                    "query_type": "no_results"
                }
            
            # Generate response
            context_entries = [entry for entry, score in initial_candidates]
            response = self._generate_template_response(user_query, context_entries)
            
            # Calculate confidence based on relevance scores
            avg_score = sum(score for entry, score in initial_candidates) / len(initial_candidates)
            confidence = min(avg_score / 2.0, 1.0)  # Normalize to 0-1
            
            return {
                "response": response,
                "sources": [
                    {
                        "id": entry.id,
                        "title": entry.title,
                        "category": entry.category,
                        "relevance_score": float(score)
                    }
                    for entry, score in initial_candidates
                ],
                "confidence": confidence,
                "query_type": "successful"
            }
    
    print("✅ Using inline RAG system (no external dependencies)")
    
except ImportError as e:
    print(f"Error setting up RAG: {e}")
    sys.exit(1)


class RAGGUI:
    def __init__(self, root):
        self.root = root
        self.root.title("🤖 E-LINK RAG System - Interactive Testing")
        self.root.geometry("900x700")
        self.root.configure(bg='#f0f0f0')
        
        # Initialize RAG system
        self.rag_system = None
        self.init_rag_system()
        
        # Create GUI components
        self.setup_ui()
        
        # Bind enter key for quick testing
        self.query_entry.bind('<Return>', lambda event: self.process_query())
        
    def init_rag_system(self):
        """Initialize RAG system in background"""
        try:
            if hasattr(self, 'status_label'):
                self.update_status("🔄 Initializing RAG system...")
            self.rag_system = ElinkRAGSystem()
            if hasattr(self, 'status_label'):
                self.update_status("✅ RAG system ready!")
        except Exception as e:
            if hasattr(self, 'status_label'):
                self.update_status(f"❌ Error: {str(e)}")
            messagebox.showerror("RAG Initialization Error", f"Failed to initialize RAG system:\n{str(e)}")
    
    def setup_ui(self):
        """Setup the GUI components"""
        # Main container
        main_frame = ttk.Frame(self.root, padding="10")
        main_frame.grid(row=0, column=0, sticky=(tk.W, tk.E, tk.N, tk.S))
        
        # Title
        title_label = ttk.Label(main_frame, text="🤖 Elink RAG System Testing", 
                              font=('Arial', 16, 'bold'))
        title_label.grid(row=0, column=0, columnspan=2, pady=(0, 20))
        
        # Status bar
        self.status_label = ttk.Label(main_frame, text="🔄 Initializing...", 
                                  font=('Arial', 10), foreground='blue')
        self.status_label.grid(row=1, column=0, columnspan=2, pady=(0, 10))
        
        # Query section
        query_frame = ttk.LabelFrame(main_frame, text="Ask Question", padding="10")
        query_frame.grid(row=2, column=0, columnspan=2, sticky=(tk.W, tk.E), pady=(0, 10))
        
        ttk.Label(query_frame, text="Your Question:").grid(row=0, column=0, sticky=tk.W)
        
        self.query_entry = ttk.Entry(query_frame, width=60, font=('Arial', 11))
        self.query_entry.grid(row=1, column=0, sticky=(tk.W, tk.E), pady=(5, 10))
        self.query_entry.focus()
        
        # Quick test buttons
        quick_frame = ttk.Frame(query_frame)
        quick_frame.grid(row=2, column=0, sticky=(tk.W, tk.E), pady=(0, 10))
        
        quick_questions = [
            "How can I increase my reach?",
            "What is E-LINK?",
            "How do I earn rewards?",
            "What is trust score?",
            "How do referrals work?",
            "How to avoid mistakes?"
        ]
        
        for i, question in enumerate(quick_questions):
            btn = ttk.Button(quick_frame, text=question[:30] + "..." if len(question) > 30 else question,
                          command=lambda q=question: self.set_query(q))
            btn.grid(row=i//3, column=i%3, sticky=(tk.W, tk.E), padx=2, pady=2)
        
        # Process button
        self.process_btn = ttk.Button(query_frame, text="🚀 Ask Question", 
                                 command=self.process_query, style='Accent.TButton')
        self.process_btn.grid(row=3, column=0, pady=10)
        
        # Response section
        response_frame = ttk.LabelFrame(main_frame, text="RAG Response", padding="10")
        response_frame.grid(row=3, column=0, columnspan=2, sticky=(tk.W, tk.E, tk.N, tk.S), pady=(0, 10))
        
        # Response text area
        self.response_text = scrolledtext.ScrolledText(response_frame, width=80, height=8, 
                                                font=('Arial', 10), wrap=tk.WORD)
        self.response_text.grid(row=0, column=0, sticky=(tk.W, tk.E, tk.N, tk.S))
        
        # Metadata section
        metadata_frame = ttk.LabelFrame(main_frame, text="Response Details", padding="10")
        metadata_frame.grid(row=4, column=0, columnspan=2, sticky=(tk.W, tk.E), pady=(0, 10))
        
        # Confidence
        self.confidence_label = ttk.Label(metadata_frame, text="Confidence: N/A", font=('Arial', 10))
        self.confidence_label.grid(row=0, column=0, sticky=tk.W, padx=(0, 20))
        
        # Query type
        self.type_label = ttk.Label(metadata_frame, text="Type: N/A", font=('Arial', 10))
        self.type_label.grid(row=0, column=1, sticky=tk.W)
        
        # Sources section
        sources_frame = ttk.LabelFrame(main_frame, text="Knowledge Sources", padding="10")
        sources_frame.grid(row=5, column=0, columnspan=2, sticky=(tk.W, tk.E, tk.N, tk.S), pady=(0, 10))
        
        # Sources list
        self.sources_text = scrolledtext.ScrolledText(sources_frame, width=80, height=6, 
                                               font=('Arial', 9), wrap=tk.WORD)
        self.sources_text.grid(row=0, column=0, sticky=(tk.W, tk.E, tk.N, tk.S))
        
        # Clear button
        clear_btn = ttk.Button(main_frame, text="🗑️ Clear All", command=self.clear_all)
        clear_btn.grid(row=6, column=0, columnspan=2, pady=10)
        
        # Configure grid weights
        self.root.columnconfigure(0, weight=1)
        self.root.rowconfigure(0, weight=1)
        main_frame.columnconfigure(0, weight=1)
        main_frame.rowconfigure(3, weight=1)
        main_frame.rowconfigure(5, weight=1)
        
        # Configure style
        style = ttk.Style()
        style.configure('Accent.TButton', font=('Arial', 11, 'bold'))
    
    def set_query(self, question):
        """Set query text and process"""
        self.query_entry.delete(0, tk.END)
        self.query_entry.insert(0, question)
        self.process_query()
    
    def process_query(self):
        """Process the user query"""
        query = self.query_entry.get().strip()
        
        if not query:
            messagebox.showwarning("Empty Query", "Please enter a question!")
            return
        
        if not self.rag_system:
            messagebox.showerror("RAG Not Ready", "RAG system is not initialized!")
            return
        
        # Disable button during processing
        self.process_btn.config(state='disabled')
        self.update_status("🔄 Processing query...")
        
        # Process in background thread
        thread = threading.Thread(target=self._process_query_thread, args=(query,))
        thread.daemon = True
        thread.start()
    
    def _process_query_thread(self, query):
        """Background thread for query processing"""
        try:
            result = self.rag_system.query(query)
            self.root.after(0, self._display_result, result)
        except Exception as e:
            self.root.after(0, self._display_error, str(e))
    
    def _display_result(self, result):
        """Display the query result"""
        # Clear previous results
        self.response_text.delete(1.0, tk.END)
        self.sources_text.delete(1.0, tk.END)
        
        # Display response
        response = result.get('response', 'No response available')
        self.response_text.insert(tk.END, response)
        
        # Display metadata
        confidence = result.get('confidence', 0)
        query_type = result.get('query_type', 'unknown')
        
        self.confidence_label.config(text=f"Confidence: {confidence:.2f}")
        self.type_label.config(text=f"Type: {query_type}")
        
        # Display sources
        sources = result.get('sources', [])
        if sources:
            sources_text = "📚 Relevant Knowledge Sources:\n\n"
            for i, source in enumerate(sources, 1):
                title = source.get('title', 'Unknown')
                category = source.get('category', 'Unknown')
                relevance = source.get('relevance_score', 0)
                sources_text += f"{i}. **{title}** (Category: {category}, Relevance: {relevance:.2f})\n"
        else:
            sources_text = "📚 No sources found"
        
        self.sources_text.insert(tk.END, sources_text)
        
        # Re-enable button
        self.process_btn.config(state='normal')
        self.update_status("✅ Query processed successfully!")
    
    def _display_error(self, error_msg):
        """Display error message"""
        self.response_text.delete(1.0, tk.END)
        self.response_text.insert(tk.END, f"❌ Error: {error_msg}")
        
        self.sources_text.delete(1.0, tk.END)
        self.sources_text.insert(tk.END, f"❌ Processing failed: {error_msg}")
        
        self.process_btn.config(state='normal')
        self.update_status(f"❌ Error: {error_msg}")
    
    def clear_all(self):
        """Clear all fields"""
        self.query_entry.delete(0, tk.END)
        self.response_text.delete(1.0, tk.END)
        self.sources_text.delete(1.0, tk.END)
        self.confidence_label.config(text="Confidence: N/A")
        self.type_label.config(text="Type: N/A")
        self.update_status("✅ Ready for new query")
        self.query_entry.focus()
    
    def update_status(self, message):
        """Update status bar"""
        self.status_label.config(text=message)
        self.root.update_idletasks()


def main():
    root = tk.Tk()
    app = RAGGUI(root)
    root.mainloop()


if __name__ == "__main__":
    main()
