package com.example.perfectaimagen.utils;

public interface ApiCallback<T> {
    void onSuccess(T result);
    void onError(String error);
}