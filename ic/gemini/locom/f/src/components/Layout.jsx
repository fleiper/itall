import React from 'react';

export default function Layout({ children, title, error, success }) {
  return (
    <div style={{ maxWidth: '400px', margin: '50px auto', padding: '20px', border: '1px solid #ccc', borderRadius: '8px', fontFamily: 'sans-serif' }}>
      <h2>{title}</h2>
      
      {error && (
        <div style={{ padding: '10px', backgroundColor: '#fdd', color: '#900', marginBottom: '15px', borderRadius: '4px' }}>
          {error}
        </div>
      )}
      
      {success && (
        <div style={{ padding: '10px', backgroundColor: '#dfd', color: '#090', marginBottom: '15px', borderRadius: '4px' }}>
          {success}
        </div>
      )}

      {children}
    </div>
  );
}